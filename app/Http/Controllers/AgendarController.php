<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servicio;
use App\Models\User;
use App\Models\Horario;
use App\Models\Cita;
use App\Models\Cliente;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AgendarController extends Controller
{
    public function index()
    {
        $servicios = Servicio::all();
        return view('agendar.index', compact('servicios'));
    }

    public function create()
    {
        $servicios = Servicio::all();
        return view('agendar.create', compact('servicios'));
    }

    public function store(Request $request)
    {
        // Si no está logueado como cliente, guardar en sesión y redirigir
        if (!Auth::guard('cliente')->check()) {
            session(['cita_pendiente' => $request->all()]);
            return redirect()->route('cliente.login')->with('info', 'Inicia sesión para confirmar tu cita');
        }

        // Validar datos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'celular' => 'required|string|max:20',
            'correo' => 'required|email|max:255',
            'servicio_id' => 'required|exists:servicios,id',
            'empleado_id' => 'required|exists:users,id',
            'fecha' => 'required|date',
            'hora' => 'required',
        ]);

        DB::beginTransaction();

        try {
            $cliente = Auth::guard('cliente')->user();

            $servicio = Servicio::findOrFail($request->servicio_id);
$duracionMinutos = intval($servicio->duracion_minutos); // asegura que sea entero

$horaInicio = Carbon::createFromFormat('H:i', $request->hora); // más estricto
$horaFin = $horaInicio->copy()->addMinutes($duracionMinutos);

Cita::create([
    'cliente_id'        => $cliente->id,
    'empleado_id'       => $request->empleado_id,
    'servicio'          => $servicio->nombre,
    'celular'           => $request->celular,
    'fecha'             => $request->fecha,
    'hora_inicio'       => $horaInicio->format('H:i:s'),
    'duracion_minutos'  => $duracionMinutos,
    'hora_fin'          => $horaFin->format('H:i:s'),
    'estado'            => 'Pendiente',
]);

            DB::commit();

            return redirect()->route('agendar.index')
                ->with('success', '✅ Cita agendada con éxito');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Ocurrió un error al agendar la cita: ' . $e->getMessage());
        }
    }

public function getDiasDisponibles($usuario_id)
{
    $dias = Horario::where('usuario_id', $usuario_id)->pluck('dia')->map(function ($d) {
        return strtolower($d);
    });

    $fechas = [];
    $hoy = Carbon::today();

    for ($i = 0; $i < 14; $i++) {
        $fecha = $hoy->copy()->addDays($i);
        $nombreDia = strtolower($fecha->translatedFormat('l'));

        if ($dias->contains($nombreDia)) {
            $fechas[] = $fecha->format('Y-m-d');
        }
    }

    return response()->json($fechas);
}

    public function getHorasDisponibles($usuario_id, $fecha)
{
    // Convertir la fecha a nombre del día (ej: "lunes")
    $diaSemana = strtolower(Carbon::parse($fecha)->translatedFormat('l'));

    // Buscar el horario del estilista para ese día
    $horario = Horario::where('usuario_id', $usuario_id)
        ->whereRaw('LOWER(dia) = ?', [$diaSemana])
        ->first();

    if (!$horario) {
        return response()->json([]);
    }

    $horaInicio = Carbon::parse($horario->hora_inicio);
    $horaFin = Carbon::parse($horario->hora_fin);

    $horasDisponibles = [];
    while ($horaInicio->lt($horaFin)) {
        $horasDisponibles[] = $horaInicio->format('H:i');
        $horaInicio->addMinutes(30);
    }

    // Filtrar horas ocupadas
    $citas = Cita::where('empleado_id', $usuario_id)
        ->whereDate('fecha', $fecha)
        ->get(['hora_inicio', 'hora_fin']);

    foreach ($citas as $cita) {
        $inicio = Carbon::parse($cita->hora_inicio);
        $fin = Carbon::parse($cita->hora_fin);

        $horasDisponibles = array_filter($horasDisponibles, function ($h) use ($inicio, $fin) {
            $hTime = Carbon::parse($h);
            return !$hTime->between($inicio, $fin);
        });
    }

    return response()->json(array_values($horasDisponibles));
}
public function getHorasDisponiblesEditar($usuario_id, $fecha, $cita_id)
{
    $diaSemana = strtolower(Carbon::parse($fecha)->translatedFormat('l'));

    $horario = Horario::where('usuario_id', $usuario_id)
        ->whereRaw('LOWER(dia) = ?', [$diaSemana])
        ->first();

    if (!$horario) {
        return response()->json([]);
    }

    $horaInicio = Carbon::parse($horario->hora_inicio);
    $horaFin = Carbon::parse($horario->hora_fin);

    $horasDisponibles = [];
    while ($horaInicio->lt($horaFin)) {
        $horasDisponibles[] = $horaInicio->format('H:i');
        $horaInicio->addMinutes(30);
    }

    // Excluir la cita actual
    $citas = Cita::where('empleado_id', $usuario_id)
        ->whereDate('fecha', $fecha)
        ->where('id', '!=', $cita_id)
        ->get(['hora_inicio', 'hora_fin']);

    foreach ($citas as $cita) {
        $inicio = Carbon::parse($cita->hora_inicio);
        $fin = Carbon::parse($cita->hora_fin);

        $horasDisponibles = array_filter($horasDisponibles, function ($h) use ($inicio, $fin) {
            $hTime = Carbon::parse($h);
            return !$hTime->between($inicio, $fin);
        });
    }

    return response()->json(array_values($horasDisponibles));
}

    private function enviarNotificacionWhatsApp($celular, $servicio, $fecha, $hora)
    {
        // Integración opcional con API de WhatsApp
    }
}
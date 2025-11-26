<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\Cita;
use App\Models\User;
use App\Models\Cliente;
use App\Models\Servicio;
use Carbon\Carbon;

class CitaController extends Controller
{
    /**
     * 📋 Mostrar todas las citas (panel admin)
     */
    public function index()
    {
        // Traer todas las citas con información de cliente y empleado
        $citas = Cita::with(['cliente', 'empleado'])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora_inicio', 'asc')
            ->get();

        return view('admin.citas.index', compact('citas'));
    }

    /**
     * 👁️ Ver detalles de una cita específica
     */
    public function show($id)
    {
        $cita = Cita::with(['cliente', 'empleado'])->findOrFail($id);
        return view('admin.citas.show', compact('cita'));
    }

    /**
     * ✏️ Actualizar el estado de la cita (por ejemplo: confirmada, cancelada)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|string|max:50',
        ]);

        $cita = Cita::findOrFail($id);
        $cita->estado = $request->estado;
        $cita->save();

        return redirect()->route('admin.citas.index')
            ->with('success', 'El estado de la cita fue actualizado correctamente.');
    }

    /**
     * ❌ Eliminar una cita
     */
    public function destroy($id)
    {
        $cita = Cita::findOrFail($id);
        $cita->delete();

        return redirect()->route('admin.citas.index')
            ->with('success', 'La cita fue eliminada correctamente.');
    }

    /**
     * 💇 Obtener estilistas que ofrecen un servicio específico (para AJAX)
     */
public function obtenerEstilistas($servicio)
{
    // Buscar estilistas que tengan asignado ese servicio
    $estilistas = \App\Models\User::where('servicio', $servicio)
        ->select('id', 'name')
        ->get();

    return response()->json($estilistas);
}


    /**
     * ⏰ Obtener horarios disponibles para un empleado y fecha (para AJAX)
     */
    public function obtenerHorarios(Request $request)
    {
        $request->validate([
            'empleado_id' => 'required|integer',
            'fecha' => 'required|date',
        ]);

        $fecha = $request->fecha;
        $empleadoId = $request->empleado_id;

        // Obtener horarios base (8:00 a 20:00)
        $horarios = [];
        for ($h = 8; $h <= 20; $h++) {
            $hora = sprintf('%02d:00', $h);
            $horarios[] = $hora;
        }

        // Citas ya ocupadas del empleado
        $ocupadas = Cita::where('empleado_id', $empleadoId)
            ->whereDate('fecha', $fecha)
            ->pluck('hora_inicio')
            ->toArray();

        // Filtrar horarios disponibles
        $disponibles = array_diff($horarios, $ocupadas);

        return response()->json(array_values($disponibles));
    }
    public function getDiasDisponibles($servicioId)
{
    // Buscar usuarios que ofrecen ese servicio
    $usuarios = \DB::table('servicio_user')
        ->where('servicio_id', $servicioId)
        ->pluck('user_id');

    // Buscar días disponibles en la tabla horarios
    $dias = \App\Models\Horario::whereIn('usuario_id', $usuarios)
        ->pluck('dia')
        ->map(fn($d) => strtolower($d))
        ->unique();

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

public function getEstilistasDisponibles($servicioId, $fecha)
{
    $nombreDia = strtolower(Carbon::parse($fecha)->translatedFormat('l'));

    $usuariosConServicio = \DB::table('servicio_user')
        ->where('servicio_id', $servicioId)
        ->pluck('user_id');

    $usuariosConHorario = \App\Models\Horario::whereRaw('LOWER(dia) = ?', [$nombreDia])
        ->pluck('usuario_id');

    $ids = $usuariosConServicio->intersect($usuariosConHorario);

    $estilistas = User::whereIn('id', $ids)->get(['id', 'name']);

    return response()->json($estilistas);
}

public function getHorasDisponibles($servicioId, $fecha, $estilistaId)
{
    $nombreDia = strtolower(Carbon::parse($fecha)->translatedFormat('l'));

    $horario = \App\Models\Horario::where('usuario_id', $estilistaId)
        ->whereRaw('LOWER(dia) = ?', [$nombreDia])
        ->first();

    if (!$horario) {
        return response()->json([]);
    }

    $servicio = Servicio::find($servicioId);
    $duracion = intval($servicio->duracion_minutos);

    $horaInicio = Carbon::parse($horario->hora_inicio);
    $horaFin = Carbon::parse($horario->hora_fin);

    $horasDisponibles = [];

    while ($horaInicio->copy()->addMinutes($duracion)->lte($horaFin)) {
        $slotInicio = $horaInicio->copy();
        $slotFin = $slotInicio->copy()->addMinutes($duracion);

        $ocupado = Cita::where('empleado_id', $estilistaId)
            ->whereDate('fecha', $fecha)
            ->where(function ($q) use ($slotInicio, $slotFin) {
                $q->whereBetween('hora_inicio', [$slotInicio, $slotFin])
                  ->orWhereBetween('hora_fin', [$slotInicio, $slotFin]);
            })
            ->exists();

        if (!$ocupado) {
            $horasDisponibles[] = $slotInicio->format('H:i');
        }

        $horaInicio->addMinutes(30);
    }

    return response()->json($horasDisponibles);
}

public function confirmar(Request $request)
{
    $request->validate([
        'servicio_id' => 'required|exists:servicios,id',
        'empleado_id' => 'required|exists:users,id',
        'fecha'       => 'required|date',
        'hora'        => 'required',
        'celular'     => 'required|string|max:20',
    ]);

    if (!Auth::guard('cliente')->check()) {
        session([
            'cita_pendiente' => $request->only([
                'servicio_id', 'empleado_id', 'fecha', 'hora', 'celular'
            ])
        ]);
        return redirect()->route('cliente.register')->with('success', '✅ Regístrate para confirmar tu cita');
    }

    $cliente = Auth::guard('cliente')->user();
    $servicio = Servicio::find($request->servicio_id);
$duracion = $servicio->duracion_minutos;

$horaInicio = Carbon::parse($request->hora);
$horaFin = $horaInicio->copy()->addMinutes($duracion);

    $existe = Cita::where('empleado_id', $request->empleado_id)
        ->whereDate('fecha', $request->fecha)
        ->whereTime('hora_inicio', $horaInicio->format('H:i:s'))
        ->exists();

    if ($existe) {
        return redirect()->back()->with('error', '⛔ El estilista ya tiene una cita en ese horario.');
    }

    $cita = Cita::create([
        'cliente_id'        => $cliente->id,
        'empleado_id'       => $request->empleado_id,
        'servicio_id'       => $servicio->id,
        'servicio'          => $servicio->nombre,
        'celular'           => $request->celular,
        'fecha'             => $request->fecha,
        'hora_inicio'       => $horaInicio->format('H:i:s'),
        'duracion_minutos'  => $duracion,
        'hora_fin'          => $horaFin->format('H:i:s'),
        'estado'            => 'Pendiente',
    ]);

    $mensaje = "✅ Hola {$cliente->nombres}, tu cita ha sido agendada con éxito.\n\n📅 Fecha: {$cita->fecha}\n🕒 Hora: {$cita->hora_inicio}\n💇 Servicio: {$cita->servicio}";

try {
    $numero = $cliente->celular;

    if (strlen($numero) === 10 && is_numeric($numero)) {
        $numeroFormateado = '57' . $numero;

        $response = Http::post("https://api.ultramsg.com/instance148737/messages/chat", [
            'token' => 'sng949tm8q5hfnwh',
            'to' => $numeroFormateado,
            'body' => $mensaje,
        ]);

        if ($response->successful()) {
            \Log::info('Mensaje enviado con éxito a ' . $numeroFormateado);
        } else {
            \Log::error('Error al enviar mensaje: ' . $response->body());
        }
    } else {
        \Log::error('Número de celular inválido: ' . $numero);
        return redirect()->route('agendar.index')->with('error', '⛔ El número de celular del cliente no es válido.');
    }
} catch (\Exception $e) {
    \Log::error('Excepción al enviar mensaje: ' . $e->getMessage());
} catch (\Exception $e) {
        \Log::error('Excepción al enviar mensaje: ' . $e->getMessage());
    }

    return redirect()->route('agendar.index')->with('success', '✅ Cita agendada con éxito y mensaje enviado por WhatsApp.');
}

public function misCitas()
{
    $cliente = Auth::guard('cliente')->user();
    $citas = Cita::where('cliente_id', $cliente->id)->orderBy('fecha')->get();

    return view('cliente.citas.index', compact('citas'));
}
public function editarCita($id)
{
    $cliente = Auth::guard('cliente')->user();
    $cita = Cita::where('cliente_id', $cliente->id)->findOrFail($id);
    $servicios = Servicio::all();

    return view('cliente.citas.edit', compact('cita', 'servicios'));
}
public function actualizarCita(Request $request, $id)
{
    $request->validate([
        'servicio_id' => 'required|exists:servicios,id',
        'fecha' => 'required|date',
        'hora' => 'required',
    ]);

    $cliente = Auth::guard('cliente')->user();
    $cita = Cita::where('cliente_id', $cliente->id)->findOrFail($id);
    $servicio = Servicio::find($request->servicio_id);

    $cita->update([
        'servicio_id' => $servicio->id,
        'servicio' => $servicio->nombre,
        'fecha' => $request->fecha,
        'hora_inicio' => $request->hora,
    ]);

    $mensaje = "✏️ Hola {$cliente->nombres}, tu cita ha sido actualizada.\n\n📅 Nueva fecha: {$cita->fecha}\n🕒 Nueva hora: {$cita->hora_inicio}\n💇 Servicio: {$cita->servicio}";

    Http::post("https://api.ultramsg.com/instance148737/messages/chat", [
        'token' => 'sng949tm8q5hfnwh',
        'to' => '57' . $cliente->celular,
        'body' => $mensaje,
    ]);

    return redirect()->route('cliente.citas.index')->with('success', '✅ Cita actualizada y mensaje enviado.');
}
public function cancelarCita($id)
{
    $cliente = Auth::guard('cliente')->user();
    $cita = Cita::where('cliente_id', $cliente->id)->findOrFail($id);

    $mensaje = "❌ Hola {$cliente->nombres}, tu cita del {$cita->fecha} a las {$cita->hora_inicio} ha sido cancelada.";

    Http::post("https://api.ultramsg.com/instance148737/messages/chat", [
        'token' => 'sng949tm8q5hfnwh',
        'to' => '57' . $cliente->celular,
        'body' => $mensaje,
    ]);

    $cita->delete();

    return redirect()->route('cliente.citas.index')->with('success', '❌ Cita cancelada y mensaje enviado.');
}

}
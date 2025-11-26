<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use App\Models\Cliente;
use App\Models\Cita;
use App\Models\Servicio;
use Carbon\Carbon;

class ClienteAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('cliente.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('correo', 'password');

        if (Auth::guard('cliente')->attempt($credentials)) {
            $cliente = Auth::guard('cliente')->user();

            if (session()->has('cita_pendiente')) {
                $datos = session('cita_pendiente');
                session()->forget('cita_pendiente');

                return $this->procesarCita($cliente, $datos);
            }

            return redirect()->route('agendar.create');
        }

        return back()->withErrors(['correo' => 'Correo o contraseña incorrectos']);
    }

    public function showRegisterForm()
    {
        return view('cliente.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'correo' => 'required|email|unique:clientes,correo|max:100',
            'celular' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $cliente = Cliente::create([
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'correo' => $request->correo,
            'celular' => $request->celular,
            'password' => Hash::make($request->password),
        ]);

        Auth::guard('cliente')->login($cliente);

        if (session()->has('cita_pendiente')) {
            $datos = session('cita_pendiente');
            session()->forget('cita_pendiente');

            return $this->procesarCita($cliente, $datos);
        }

        return redirect()->route('agendar.create')->with('success', '✅ Registro exitoso. Puedes agendar tu cita.');
    }

    private function procesarCita($cliente, $datos)
    {
        $servicio = Servicio::find($datos['servicio_id']);
        $duracion = $servicio ? $servicio->duracion_minutos : 30;

        $horaInicio = Carbon::parse($datos['hora']);
        $horaFin = $horaInicio->copy()->addMinutes($duracion);

        $cita = Cita::create([
            'cliente_id'        => $cliente->id,
            'empleado_id'       => $datos['empleado_id'],
            'servicio_id'       => $servicio->id,
            'servicio'          => $servicio->nombre,
            'celular'           => $datos['celular'],
            'fecha'             => $datos['fecha'],
            'hora_inicio'       => $horaInicio->format('H:i:s'),
            'duracion_minutos'  => $duracion,
            'hora_fin'          => $horaFin->format('H:i:s'),
            'estado'            => 'Pendiente',
        ]);

        // Enviar mensaje por WhatsApp
        try {
            $numero = $cliente->celular;

            if (strlen($numero) === 10 && is_numeric($numero)) {
                $numeroFormateado = '57' . $numero;

                $mensaje = "✅ Hola {$cliente->nombres}, tu cita ha sido agendada con éxito.\n\n📅 Fecha: {$cita->fecha}\n🕒 Hora: {$cita->hora_inicio}\n💇 Servicio: {$cita->servicio}";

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
        }

        return redirect()->route('agendar.index')->with('success', '✅ Cita agendada con éxito y mensaje enviado por WhatsApp.');
    }

    public function logout()
    {
        Auth::guard('cliente')->logout();
        return redirect()->route('agendar.index');
    }
}
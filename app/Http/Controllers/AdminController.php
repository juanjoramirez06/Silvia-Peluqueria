<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cliente;
use App\Models\Horario;
use App\Models\Cita;


class AdminController extends Controller
{
public function index()
{
    return view('admin.index', [
        'total_usuarios' => User::count(),
        'total_clientes' => Cliente::count(),
        'total_horarios' => Horario::count(),
        'total_citas' => Cita::count(),
    ]);
}

}

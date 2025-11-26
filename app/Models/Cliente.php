<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cliente extends Authenticatable
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'nombres',
        'apellidos',
        'correo',
        'celular',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function citas()
    {
        return $this->hasMany(Cita::class);
    }
}
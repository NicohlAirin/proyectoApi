<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;

    protected $table = 'empleados';
    protected $primaryKey = 'id_empleado';
    public $timestamps = false; // si tu tabla no tiene created_at / updated_at

    protected $fillable = [
        'nombre',
        'apellidos',
        'identificacion',
        'telefono',
        'contanto_emergencia',
        'correo',
        'ciudad',
        'genero',
        'direccion',
        'id_cargo',
        'id_usuario',
        'id_empresa',
        'fecha_ingreso',
        'contrasena'
    ];

    protected $hidden = [
        'contrasena'
    ];
}

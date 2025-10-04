<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class AuthController extends Controller
{
    /**
     * 🧑‍💻 Inicio de sesión para usuarios (con cédula y celular)
     */
    public function login(Request $request)
    {
        // Validar los datos
        $request->validate([
            'usuario' => 'required|string',
            'contrasena' => 'required|string',
        ]);

        // Buscar al usuario por número de cédula
        $usuario = Usuario::where('usuario', $request->usuario)->first();

        if (!$usuario) {
            return response()->json(['mensaje' => 'Usuario no encontrado'], 401);
        }

        // Verificar contraseña (en este caso no está encriptada, se compara directamente)
        if ($usuario->contrasena !== $request->contrasena) {
            return response()->json(['mensaje' => 'Contraseña incorrecta'], 401);
        }

        // Si todo está bien
        return response()->json([
            'mensaje' => 'Inicio de sesión exitoso',
            'usuario' => $usuario,
        ], 200);
    }
}

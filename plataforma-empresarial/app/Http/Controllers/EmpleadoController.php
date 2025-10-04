<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmpleadoController extends Controller
{
    /**
     * 📋 Listar todos los empleados
     */
    public function index()
    {
        $empleados = Empleado::all();
        return response()->json($empleados, 200);
    }

    /**
     * ➕ Crear un nuevo empleado
     */
    public function store(Request $request)
{
    // Validación de los datos
    $validated = $request->validate([
        'nombre' => 'required|string',
        'apellidos' => 'required|string',
        'identificacion' => 'required|string|unique:empleados,identificacion',
        'telefono' => 'nullable|string',
        'contacto_emergencia' => 'nullable|string',
        'correo' => 'required|email|unique:empleados,correo',
        'ciudad' => 'required|string',
        'genero' => 'required|string',
        'direccion' => 'required|string',
        'id_cargo' => 'required|integer',
        'id_usuario' => 'nullable|integer',
        'id_empresa' => 'required|integer',
        'fecha_ingreso' => 'required|date',
        'contrasena' => 'required|string|min:6',
    ]);

    // Hashear la contraseña
    $validated['contrasena'] = Hash::make($validated['contrasena']);

    // Crear el empleado
    $empleado = Empleado::create($validated);

    // Respuesta JSON clara para Postman
    return response()->json([
        'message' => 'Empleado creado exitosamente',
        'empleado' => [
            'id_empleado' => $empleado->id_empleado,
            'nombre' => $empleado->nombre,
            'apellidos' => $empleado->apellidos,
            'identificacion' => $empleado->identificacion,
            'correo' => $empleado->correo,
            'telefono' => $empleado->telefono,
            'contacto_emergencia' => $empleado->contacto_emergencia,
            'ciudad' => $empleado->ciudad,
            'genero' => $empleado->genero,
            'direccion' => $empleado->direccion,
            'id_cargo' => $empleado->id_cargo,
            'id_usuario' => $empleado->id_usuario,
            'id_empresa' => $empleado->id_empresa,
            'fecha_ingreso' => $empleado->fecha_ingreso,
        ]
    ], 201);
}
    /**
     * 👀 Mostrar un empleado específico
     */
    public function show($id)
    {
        $empleado = Empleado::find($id);

        if (!$empleado) {
            return response()->json(['message' => 'Empleado no encontrado'], 404);
        }

        return response()->json($empleado, 200);
    }

    /**
     * ✏️ Actualizar un empleado
     */
    public function update(Request $request, $id)
    {
        $empleado = Empleado::find($id);

        if (!$empleado) {
            return response()->json(['message' => 'Empleado no encontrado'], 404);
        }

        $validated = $request->validate([
            'nombre' => 'sometimes|string',
            'apellidos' => 'sometimes|string',
            'telefono' => 'sometimes|nullable|string',
            'contanto_emergencia' => 'sometimes|nullable|string',
            'correo' => 'sometimes|email|unique:empleados,correo,' . $id . ',id_empleado',
            'ciudad' => 'sometimes|string',
            'genero' => 'sometimes|string',
            'direccion' => 'sometimes|string',
            'id_cargo' => 'sometimes|integer',
            'id_usuario' => 'sometimes|nullable|integer',
            'id_empresa' => 'sometimes|integer',
            'fecha_ingreso' => 'sometimes|date',
            'contrasena' => 'sometimes|string|min:6',
        ]);

        if (isset($validated['contrasena'])) {
            $validated['contrasena'] = Hash::make($validated['contrasena']);
        }

        $empleado->update($validated);

        return response()->json([
            'message' => 'Empleado actualizado correctamente',
            'empleado' => $empleado
        ], 200);
    }

    /**
     * 🗑️ Eliminar un empleado
     */
    public function destroy($id)
    {
        $empleado = Empleado::find($id);

        if (!$empleado) {
            return response()->json(['message' => 'Empleado no encontrado'], 404);
        }

        $empleado->delete();

        return response()->json(['message' => 'Empleado eliminado correctamente'], 200);
    }
}

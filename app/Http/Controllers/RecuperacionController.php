<?php

namespace App\Http\Controllers;

use App\Models\UsuarioProfesor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RecuperacionController extends Controller
{
    /**
     * 1️⃣ Obtener preguntas del usuario
     */
    public function obtenerPreguntas(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $usuario = UsuarioProfesor::where('email', $request->email)->first();

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        return response()->json([
            'pregunta1' => $usuario->pregunta1,
            'pregunta2' => $usuario->pregunta2,
        ]);
    }

    /**
     * 2️⃣ Validar respuestas (corregido 🔥)
     */
    public function validarPreguntas(Request $request)
    {
        $request->validate([
            'email'      => 'required|email',
            'respuesta1' => 'required|string',
            'respuesta2' => 'required|string',
        ]);

        $usuario = UsuarioProfesor::where('email', $request->email)->first();

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        // Normalizar para comparar correctamente
        $r1 = strtolower(trim($request->respuesta1));
        $r2 = strtolower(trim($request->respuesta2));
        $db1 = strtolower(trim($usuario->respuesta1));
        $db2 = strtolower(trim($usuario->respuesta2));

        // Validar (ahora sin Hash::check)
        $ok1 = $r1 === $db1;
        $ok2 = $r2 === $db2;

        return response()->json([
            'validado' => $ok1 && $ok2
        ]);
    }

    /**
     * 3️⃣ Resetear contraseña
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6'
        ]);

        $usuario = UsuarioProfesor::where('email', $request->email)->first();

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        // Cambiar contraseña
        $usuario->password = Hash::make($request->password);
        $usuario->save();

        return response()->json([
            'mensaje'  => 'Contraseña cambiada correctamente ✔️',
            'cambiado' => true
        ]);
    }
}
 
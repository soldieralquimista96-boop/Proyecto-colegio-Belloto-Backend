<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CuentaController extends Controller
{
    // ============================================
    //   OBTENER PERFIL
    // ============================================
    public function perfil()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        return response()->json($user);
    }

    // ============================================
    //   CAMBIAR NOMBRE
    // ============================================
    public function actualizarNombre(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|min:3'
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $user->nombre_completo = $request->nombre;
        $user->save();

        return response()->json(['message' => 'Nombre actualizado correctamente']);
    }

    // ============================================
    //   CAMBIAR CONTRASEÑA
    // ============================================
    public function actualizarPassword(Request $request)
    {
        $request->validate([
            'actual' => 'required|string',
            'nueva'  => 'required|string|min:6'
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        // Validar clave actual
        if (!Hash::check($request->actual, $user->password)) {
            return response()->json(['error' => 'Contraseña actual incorrecta'], 400);
        }

        // Guardar nueva clave
        $user->password = Hash::make($request->nueva);
        $user->save();

        return response()->json(['message' => 'Contraseña actualizada correctamente']);
    }

    // ============================================
    //   VALIDAR CONTRASEÑA PARA EDITAR PREGUNTAS
    // ============================================
    public function validarPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string'
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        // Verificar contraseña
        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['valido' => false], 200);
        }

        return response()->json(['valido' => true], 200);
    }

    // ============================================
    //   ACTUALIZAR PREGUNTAS DE SEGURIDAD
    // ============================================
    public function actualizarPreguntas(Request $request)
    {
        $request->validate([
            'pregunta1' => 'required|string',
            'respuesta1' => 'required|string',
            'pregunta2' => 'required|string',
            'respuesta2' => 'required|string',
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $user->pregunta1 = $request->pregunta1;
        $user->respuesta1 = $request->respuesta1;
        $user->pregunta2 = $request->pregunta2;
        $user->respuesta2 = $request->respuesta2;
        $user->save();

        return response()->json(['message' => 'Preguntas actualizadas correctamente']);
    }
}
 
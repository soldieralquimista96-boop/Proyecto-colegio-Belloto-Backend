<?php

namespace App\Http\Controllers;

use App\Models\Asignatura;
use Illuminate\Http\Request;

class AsignaturaController extends Controller
{
    /**
     * 📋 Listar asignaturas según el rol del usuario autenticado
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // 👩‍💼 Admin_profesor → ve todas
        if ($user->rol === 'admin_profesor') {
            $asignaturas = Asignatura::orderBy('nombre_asignatura')->get();
        } else {
            // 👩‍🏫 Profesor → solo las asignaturas asignadas en asignatura_profesor
            $asignaturas = Asignatura::join('asignatura_profesor', 'asignaturas.id_asignatura', '=', 'asignatura_profesor.id_asignatura')
                ->where('asignatura_profesor.id_profesor', $user->id_profesor)
                ->select('asignaturas.*')
                ->orderBy('nombre_asignatura')
                ->get();
        }

        return response()->json($asignaturas, 200);
    }

    /**
     * ➕ Crear una nueva asignatura (solo admin_profesor)
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->rol !== 'admin_profesor') {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $validated = $request->validate([
            'nombre_asignatura' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $asignatura = Asignatura::create($validated);

        return response()->json([
            'message' => 'Asignatura creada correctamente ✅',
            'asignatura' => $asignatura,
        ], 201);
    }

    /**
     * 🔍 Mostrar una asignatura específica
     */
    public function show($id)
    {
        $asignatura = Asignatura::find($id);

        if (!$asignatura) {
            return response()->json(['message' => 'Asignatura no encontrada'], 404);
        }

        return response()->json($asignatura, 200);
    }

    /**
     * ✏️ Actualizar una asignatura (solo admin_profesor)
     */
    public function update(Request $request, $id)
    {
        $user = $request->user();

        if ($user->rol !== 'admin_profesor') {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $asignatura = Asignatura::find($id);
        if (!$asignatura) {
            return response()->json(['message' => 'Asignatura no encontrada'], 404);
        }

        $validated = $request->validate([
            'nombre_asignatura' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $asignatura->update($validated);

        return response()->json([
            'message' => 'Asignatura actualizada correctamente ✏️',
            'asignatura' => $asignatura,
        ], 200);
    }

    /**
     * 🗑️ Eliminar una asignatura (solo admin_profesor)
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user();

        if ($user->rol !== 'admin_profesor') {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $asignatura = Asignatura::find($id);
        if (!$asignatura) {
            return response()->json(['message' => 'Asignatura no encontrada'], 404);
        }

        $asignatura->delete();

        return response()->json(['message' => 'Asignatura eliminada correctamente 🗑️'], 200);
    }

    /**
     * ⭐⭐⭐ NUEVO: Lista COMPLETA de asignaturas SIN importar el rol
     * Usado para la pantalla general de Asignaturas
     */
    public function todas()
    {
        return response()->json(
            Asignatura::orderBy('nombre_asignatura')->get(),
            200
        );
    }
}

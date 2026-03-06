<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    /**
     * Mostrar todos los estudiantes
     */
    public function index()
    {
        $estudiantes = Estudiante::with('curso')
            ->orderBy('nombre_completo')
            ->get();

        return response()->json($estudiantes, 200);
    }

    /**
     * Mostrar un estudiante por ID
     */
    public function show($id)
    {
        $estudiante = Estudiante::with('curso')->find($id);

        if (!$estudiante) {
            return response()->json(['message' => 'Estudiante no encontrado'], 404);
        }

        return response()->json($estudiante, 200);
    }

    /**
     * Crear un estudiante (solo admin_profesor)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_completo'  => 'required|string|max:255',
            'rut'              => 'required|string|max:20|unique:estudiantes,rut',
            'fecha_nacimiento' => 'nullable|date',
            'sexo'             => 'nullable|in:M,F',
            'id_curso'         => 'required|integer|exists:cursos,id_curso',
        ]);

        $estudiante = Estudiante::create($validated);

        return response()->json([
            'message' => 'Estudiante creado correctamente',
            'estudiante' => $estudiante,
        ], 201);
    }

    /**
     * Actualizar estudiante (solo admin_profesor)
     */
    public function update(Request $request, $id)
    {
        $estudiante = Estudiante::find($id);

        if (!$estudiante) {
            return response()->json(['message' => 'Estudiante no encontrado'], 404);
        }

        $validated = $request->validate([
            'nombre_completo'  => 'required|string|max:255',
            'rut'              => 'required|string|max:20|unique:estudiantes,rut,' . $id . ',id_estudiante',
            'fecha_nacimiento' => 'nullable|date',
            'sexo'             => 'nullable|in:M,F',
            'id_curso'         => 'required|integer|exists:cursos,id_curso',
        ]);

        $estudiante->update($validated);

        return response()->json([
            'message' => 'Estudiante actualizado correctamente',
            'estudiante' => $estudiante
        ], 200);
    }

    /**
     * Eliminar estudiante (solo admin_profesor)
     */
    public function destroy($id)
    {
        $estudiante = Estudiante::find($id);

        if (!$estudiante) {
            return response()->json(['message' => 'Estudiante no encontrado'], 404);
        }

        $estudiante->delete();

        return response()->json(['message' => 'Estudiante eliminado correctamente'], 200);
    }

    /**
     * ⭐ Obtener estudiantes que pertenecen a un curso
     *    Usado por el módulo Responder Prueba
     */
    public function estudiantesPorCurso($id)
    {
        $estudiantes = Estudiante::where('id_curso', $id)
            ->orderBy('nombre_completo')
            ->get();

        return response()->json($estudiantes, 200);
    }
}
 
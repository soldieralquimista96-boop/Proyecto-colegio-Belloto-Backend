<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    // ============================================================
    // LISTAR CURSOS (TODOS)
    // ============================================================
    public function index()
    {
        return response()->json(Curso::all());
    }

    // ============================================================
    // LISTAR SOLO CURSOS ACTIVOS
    // ============================================================
    public function activos()
    {
        return response()->json(
            Curso::where('archivado', false)->get()
        );
    }

    // ============================================================
    // LISTAR CURSOS ARCHIVADOS
    // ============================================================
    public function archivados()
    {
        return response()->json(
            Curso::where('archivado', true)->get()
        );
    }

    // ============================================================
    // CREAR UN NUEVO CURSO
    // ============================================================
    public function store(Request $request)
    {
        $request->validate([
            'nombre_curso' => 'required|string|max:255',
            'nivel' => 'required|string|max:100',
            'anio' => 'required|integer|min:1900|max:2100',
        ]);

        $curso = Curso::create($request->all());
        return response()->json($curso, 201);
    }

    // ============================================================
    // MOSTRAR CURSO POR ID
    // ============================================================
    public function show($id)
    {
        $curso = Curso::findOrFail($id);
        return response()->json($curso);
    }

    // ============================================================
    // ESTUDIANTES POR CURSO
    // ============================================================
    public function estudiantesPorCurso($id_curso)
    {
        $curso = Curso::with('estudiantes')->find($id_curso);

        if (!$curso) {
            return response()->json(['message' => 'Curso no encontrado'], 404);
        }

        return response()->json($curso->estudiantes);
    }

    // ============================================================
    // ACTUALIZAR CURSO
    // ============================================================
    public function update(Request $request, $id)
    {
        $curso = Curso::findOrFail($id);

        $request->validate([
            'nombre_curso' => 'required|string|max:255',
            'nivel' => 'required|string|max:100',
            'anio' => 'required|integer|min:1900|max:2100',
        ]);

        $curso->update($request->all());
        return response()->json($curso);
    }

    // ============================================================
    // ARCHIVAR CURSO
    // ============================================================
    public function archivar($id)
    {
        $curso = Curso::findOrFail($id);

        $curso->archivado = true;
        $curso->save();

        return response()->json(['message' => 'Curso archivado correctamente']);
    }

    // ============================================================
    // RESTAURAR CURSO
    // ============================================================
    public function restaurar($id)
    {
        $curso = Curso::findOrFail($id);

        $curso->archivado = false;
        $curso->save();

        return response()->json(['message' => 'Curso restaurado correctamente']);
    }

    // ============================================================
    // ELIMINAR CURSO
    // ============================================================
    public function destroy($id)
    {
        Curso::destroy($id);
        return response()->json(['message' => 'Curso eliminado correctamente']);
    }
}
 
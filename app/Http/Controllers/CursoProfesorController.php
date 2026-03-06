<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CursoProfesor;
use App\Models\Curso;
use App\Models\UsuarioProfesor;

class CursoProfesorController extends Controller
{
    // 📜 1️⃣ Todas las relaciones
    public function index()
    {
        $relaciones = CursoProfesor::with(['curso', 'profesor'])
            ->orderBy('id_curso')->orderBy('id_profesor')->get();

        return response()->json([
            'message' => 'Relaciones obtenidas',
            'data' => $relaciones
        ]);
    }

    // 👥 2️⃣ Profesores de un curso
    public function profesoresPorCurso($id_curso)
    {
        $curso = Curso::with(['profesores:id_profesor,nombre_completo'])->find($id_curso);

        if (!$curso) return response()->json(['message' => 'Curso no existe'], 404);

        return response()->json([
            'curso' => [
                'id_curso' => $curso->id_curso,
                'nombre_curso' => $curso->nombre_curso
            ],
            'profesores' => $curso->profesores
        ]);
    }

    // 🎓 3️⃣ Cursos asignados a un profesor (ADMIN o PROFESOR)
    public function cursosPorProfesor($id_profesor)
    {
        $user = auth()->user();

        // ⭐ ADMIN → ver cursos del profesor seleccionado
        if ($user->rol === 'admin_profesor') {

            $profesor = UsuarioProfesor::with(['cursos:id_curso,nombre_curso,anio'])
                ->findOrFail($id_profesor);

            return response()->json([
                'profesor' => [
                    'id_profesor' => $profesor->id_profesor,
                    'nombre_completo' => $profesor->nombre_completo
                ],
                'cursos' => $profesor->cursos->map(function ($curso) {
                    return [
                        'id_curso' => $curso->id_curso,
                        'nombre_curso' => $curso->nombre_curso,
                        'anio' => $curso->anio
                    ];
                })
            ]);
        }

        // ⭐ PROFESOR NORMAL
        $profesor = UsuarioProfesor::with(['cursos:id_curso,nombre_curso,anio'])
            ->findOrFail($id_profesor);

        return response()->json([
            'profesor' => [
                'id_profesor' => $profesor->id_profesor,
                'nombre_completo' => $profesor->nombre_completo
            ],
            'cursos' => $profesor->cursos->map(function ($curso) {
                return [
                    'id_curso' => $curso->id_curso,
                    'nombre_curso' => $curso->nombre_curso,
                    'anio' => $curso->anio
                ];
            })
        ]);
    }

    // ➕ 4️⃣ Asignar curso a profesor
    public function asignar(Request $request)
    {
        $data = $request->validate([
            'id_profesor' => 'required|exists:usuario_profesor,id_profesor',
            'id_curso' => 'required|exists:cursos,id_curso',
        ]);

        $curso = Curso::find($data['id_curso']);
        $curso->profesores()->syncWithoutDetaching([$data['id_profesor']]);

        $rel = CursoProfesor::with(['curso', 'profesor'])
            ->where('id_curso', $data['id_curso'])
            ->where('id_profesor', $data['id_profesor'])
            ->first();

        return response()->json([
            'message' => 'Asignado correctamente',
            'data' => $rel
        ]);
    }

    // ♻️ 5️⃣ Actualizar relación
    public function actualizar(Request $request, $id_profesor, $id_curso)
    {
        $actual = CursoProfesor::where('id_profesor', $id_profesor)
            ->where('id_curso', $id_curso)->first();

        if (!$actual) return response()->json(['message' => 'No existe'], 404);

        $data = $request->validate([
            'id_profesor' => 'nullable|exists:usuario_profesor,id_profesor',
            'id_curso' => 'nullable|exists:cursos,id_curso',
        ]);

        $nuevoProfesor = $data['id_profesor'] ?? $id_profesor;
        $nuevoCurso = $data['id_curso'] ?? $id_curso;

        if ($nuevoProfesor == $id_profesor && $nuevoCurso == $id_curso) {
            return response()->json(['message' => 'Sin cambios'], 200);
        }

        $duplicado = CursoProfesor::where('id_profesor', $nuevoProfesor)
            ->where('id_curso', $nuevoCurso)->exists();

        if ($duplicado) {
            return response()->json(['message' => 'Duplicado'], 422);
        }

        DB::transaction(function () use ($id_profesor, $id_curso, $nuevoProfesor, $nuevoCurso) {
            Curso::find($id_curso)?->profesores()->detach($id_profesor);
            Curso::find($nuevoCurso)?->profesores()->syncWithoutDetaching([$nuevoProfesor]);
        });

        return response()->json(['message' => 'Actualizado']);
    }

    // ❌ 6️⃣ Eliminar asignación
    public function eliminar($id_profesor, $id_curso)
    {
        $rel = CursoProfesor::where('id_profesor', $id_profesor)
            ->where('id_curso', $id_curso)
            ->first();

        if (!$rel) return response()->json(['message' => 'No existe'], 404);

        Curso::find($id_curso)?->profesores()->detach($id_profesor);

        return response()->json(['message' => 'Eliminado']);
    }
}
 
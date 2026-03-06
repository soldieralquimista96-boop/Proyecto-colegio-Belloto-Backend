<?php

namespace App\Http\Controllers;

use App\Models\Prueba;
use App\Models\AsignaturaProfesor;
use App\Models\CursoProfesor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PruebaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->rol === 'admin_profesor') {
            return Prueba::with(['asignatura', 'curso', 'profesor'])->get();
        }

        $cursos = CursoProfesor::where('id_profesor', $user->id_profesor)->pluck('id_curso');
        $asignaturas = AsignaturaProfesor::where('id_profesor', $user->id_profesor)->pluck('id_asignatura');

        return Prueba::with(['asignatura', 'curso', 'profesor'])
            ->where(function ($q) use ($user, $cursos, $asignaturas) {
                $q->where('id_profesor', $user->id_profesor)
                  ->orWhereIn('id_curso', $cursos)
                  ->orWhereIn('id_asignatura', $asignaturas);
            })
            ->get();
    }

    public function porProfesor($id_profesor)
    {
        $user = Auth::user();

        if ($user->rol !== 'admin_profesor' && $user->id_profesor != $id_profesor) {
            return response()->json(['message' => '🚫 No autorizado'], 403);
        }

        return Prueba::with(['asignatura', 'curso', 'profesor'])
            ->where('id_profesor', $id_profesor)
            ->get();
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'titulo'        => 'required|string|max:255',
            'descripcion'   => 'nullable|string',
            'fecha'         => 'required|date',
            'id_asignatura' => 'required|exists:asignaturas,id_asignatura',
            'id_curso'      => 'required|exists:cursos,id_curso',
            'puntaje_total' => 'nullable|integer|min:0',
            'nota_min'      => 'nullable|numeric|min:1|max:7',
            'nota_max'      => 'nullable|numeric|min:1|max:7',
        ]);

        $prueba = Prueba::create([
            'titulo'        => $validated['titulo'],
            'descripcion'   => $validated['descripcion'] ?? null,
            'fecha'         => $validated['fecha'],
            'id_asignatura' => $validated['id_asignatura'],
            'id_curso'      => $validated['id_curso'],
            'id_profesor'   => $user->id_profesor,
            'puntaje_total' => $request->puntaje_total,
            'nota_min'      => $request->nota_min ?? 1.0,
            'nota_max'      => $request->nota_max ?? 7.0,
        ]);

        return response()->json([
            'message' => '✅ Prueba creada correctamente',
            'data'    => $prueba->load(['asignatura', 'curso', 'profesor'])
        ], 201);
    }

    public function show($id)
    {
        $user = Auth::user();
        $prueba = Prueba::with(['asignatura', 'curso', 'profesor'])->find($id);

        if (!$prueba) {
            return response()->json(['message' => '❌ Prueba no encontrada'], 404);
        }

        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json(['message' => '🚫 No autorizado'], 403);
        }

        return response()->json($prueba, 200);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $prueba = Prueba::find($id);

        if (!$prueba) {
            return response()->json(['message' => '❌ Prueba no encontrada'], 404);
        }

        if ($user->rol !== 'admin_profesor' && $user->id_profesor !== $prueba->id_profesor) {
            return response()->json(['message' => '🚫 No autorizado'], 403);
        }

        $validated = $request->validate([
            'titulo'        => 'required|string|max:255',
            'descripcion'   => 'nullable|string',
            'fecha'         => 'required|date',
            'id_asignatura' => 'required|exists:asignaturas,id_asignatura',
            'id_curso'      => 'required|exists:cursos,id_curso',
            'puntaje_total' => 'nullable|integer|min:0',
            'nota_min'      => 'nullable|numeric|min:1|max:7',
            'nota_max'      => 'nullable|numeric|min:1|max:7',
        ]);

        $prueba->update($validated);

        return response()->json([
            'message' => 'Prueba actualizada correctamente',
            'data'    => $prueba->load(['asignatura', 'curso', 'profesor'])
        ], 200);
    }

    /**
     * 🔄 Cambiar curso y asignatura
     */
    public function cambiarCursoAsignatura(Request $request, $id)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'id_curso'      => 'required|exists:cursos,id_curso',
            'id_asignatura' => 'required|exists:asignaturas,id_asignatura',
        ]);

        $prueba = Prueba::find($id);

        if (!$prueba) {
            return response()->json(['message' => '❌ Prueba no encontrada'], 404);
        }

        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json(['message' => '🚫 No autorizado'], 403);
        }

        $prueba->update([
            'id_curso'      => $validated['id_curso'],
            'id_asignatura' => $validated['id_asignatura'],
        ]);

        return response()->json([
            'message' => '🔄 Curso y asignatura actualizados correctamente.',
            'data'    => $prueba->load(['asignatura', 'curso', 'profesor'])
        ], 200);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $prueba = Prueba::find($id);

        if (!$prueba) {
            return response()->json(['message' => '❌ Prueba no encontrada'], 404);
        }

        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json(['message' => '🚫 No autorizado'], 403);
        }

        $prueba->delete();

        return response()->json(['message' => '🗑️ Prueba eliminada correctamente']);
    }

    /* 🗂️ Archivar una prueba */
      
    public function archivar($id)
    {
        $user = Auth::user();
        $prueba = Prueba::find($id);

        if (!$prueba) {
            return response()->json(['message' => '❌ Prueba no encontrada'], 404);
        }

        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json(['message' => '🚫 No autorizado'], 403);
        }

        $prueba->archivada = true;
        $prueba->save();

        return response()->json(['message' => '📁 Prueba archivada correctamente']);
    }

    /* Restaurar una prueba archivada   */
    public function restaurar($id)
    {
        $user = Auth::user();
        $prueba = Prueba::find($id);

        if (!$prueba) {
            return response()->json(['message' => '❌ Prueba no encontrada'], 404);
        }

        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json(['message' => '🚫 No autorizado'], 403);
        }

        $prueba->archivada = false;
        $prueba->save();

        return response()->json(['message' => '📤 Prueba restaurada correctamente']);
    }

}
 
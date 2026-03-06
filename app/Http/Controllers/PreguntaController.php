<?php

namespace App\Http\Controllers;

use App\Models\Pregunta;
use App\Models\Prueba;
use App\Models\Alternativa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PreguntaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * 📋 Listar todas las preguntas de una prueba
     */
    public function index($id_prueba)
    {
        $user = Auth::user();
        $prueba = Prueba::find($id_prueba);

        if (!$prueba) {
            return response()->json([], 200);
        }

        // 🚫 Solo dueño o admin
        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json([], 200);
        }

        $preguntas = Pregunta::with(['prueba.profesor'])
            ->where('id_prueba', $id_prueba)
            ->orderBy('numero_pregunta', 'asc')
            ->get();

        return response()->json($preguntas, 200);
    }

    /**
     * 🆕 Crear pregunta
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_prueba' => 'required|exists:pruebas,id_prueba',
            'texto_pregunta' => 'required|string|max:1000',
            'numero_pregunta' => 'required|integer|min:1',
            'puntaje_pregunta' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $prueba = Prueba::find($request->id_prueba);

        if (!$prueba) {
            return response()->json(['message' => '❌ Prueba no encontrada.'], 404);
        }

        // 🚫 Validar dueño
        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json([
                'message' => '🚫 No autorizado para agregar preguntas en esta prueba.'
            ], 403);
        }

        // ---------------------------------------------
        // 🟢 CREAR PREGUNTA
        // ---------------------------------------------
        $pregunta = Pregunta::create([
            'id_prueba' => $request->id_prueba,
            'texto_pregunta' => $request->texto_pregunta,
            'numero_pregunta' => $request->numero_pregunta,
            'puntaje_pregunta' => $request->puntaje_pregunta
        ]);

        // ---------------------------------------------
        // 🟢 CREAR ALTERNATIVA "OMITIDA" AUTOMÁTICAMENTE
        // ---------------------------------------------
        Alternativa::create([
            'id_pregunta' => $pregunta->id_pregunta,
            'texto_alternativa' => 'Respuesta omitida',
            'es_correcta' => false,
            'letra' => null // SIN LETRA
        ]);

        return response()->json([
            'message' => '✅ Pregunta creada correctamente.',
            'data' => $pregunta->load('prueba.profesor')
        ], 201);
    }

    /**
     * ✏️ Actualizar pregunta
     */
    public function update(Request $request, $id)
    {
        $pregunta = Pregunta::find($id);

        if (!$pregunta) {
            return response()->json(['message' => '❌ Pregunta no encontrada.'], 404);
        }

        $user = Auth::user();
        $prueba = Prueba::find($pregunta->id_prueba);

        // 🚫 Solo dueño o admin
        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json(['message' => '🚫 No autorizado.'], 403);
        }

        $request->validate([
            'texto_pregunta' => 'required|string|max:1000',
            'numero_pregunta' => 'required|integer|min:1',
            'puntaje_pregunta' => 'required|integer|min:1',
        ]);

        $pregunta->update([
            'texto_pregunta' => $request->texto_pregunta,
            'numero_pregunta' => $request->numero_pregunta,
            'puntaje_pregunta' => $request->puntaje_pregunta,
        ]);

        return response()->json([
            'message' => '✅ Pregunta actualizada correctamente.',
            'data' => $pregunta->load('prueba.profesor')
        ], 200);
    }

    /**
     * 🔍 Mostrar una pregunta
     */
    public function show($id_pregunta)
    {
        $pregunta = Pregunta::with('prueba.profesor')->find($id_pregunta);

        if (!$pregunta) {
            return response()->json(['message' => '❌ Pregunta no encontrada.'], 404);
        }

        $user = Auth::user();
        $prueba = $pregunta->prueba;

        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json(['message' => '🚫 No autorizado.'], 403);
        }

        return response()->json($pregunta, 200);
    }

    /**
     * 🗑️ Eliminar pregunta
     */
    public function destroy($id)
    {
        $pregunta = Pregunta::find($id);

        if (!$pregunta) {
            return response()->json(['message' => '❌ Pregunta no encontrada.'], 404);
        }

        $user = Auth::user();
        $prueba = Prueba::find($pregunta->id_prueba);

        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json(['message' => '🚫 No autorizado.'], 403);
        }

        $pregunta->delete();

        return response()->json(['message' => '🗑️ Pregunta eliminada correctamente.'], 200);
    }
}
 
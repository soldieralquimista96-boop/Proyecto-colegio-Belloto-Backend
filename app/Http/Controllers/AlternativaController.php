<?php

namespace App\Http\Controllers;

use App\Models\Alternativa;
use App\Models\Pregunta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlternativaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * 📋 Obtener alternativas de una pregunta (PROTEGIDO)
     */
    public function porPregunta($id_pregunta)
    {
        $pregunta = Pregunta::with('prueba')->find($id_pregunta);

        if (!$pregunta) {
            return response()->json(['message' => '❌ Pregunta no encontrada'], 404);
        }

        $user = Auth::user();
        $prueba = $pregunta->prueba;

        // 🚫 Solo dueño o admin
        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json(['message' => '🚫 No autorizado'], 403);
        }

        // ✔ Alternativas ordenadas
        $alternativas = Alternativa::where('id_pregunta', $id_pregunta)
            ->orderBy('id_alternativa')
            ->get();

        return response()->json($alternativas, 200);
    }

    /**
     * 📋 Obtener alternativa por ID (PROTEGIDO)
     */
    public function show($id)
    {
        $alt = Alternativa::with('pregunta.prueba')->find($id);

        if (!$alt) {
            return response()->json(['message' => '❌ Alternativa no encontrada'], 404);
        }

        $user = Auth::user();
        $prueba = $alt->pregunta->prueba;

        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json(['message' => '🚫 No autorizado'], 403);
        }

        return response()->json($alt, 200);
    }

    /**
     * 🆕 Crear alternativa (PROTEGIDO)
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_pregunta' => 'required|exists:preguntas,id_pregunta',
            'texto_alternativa' => 'required|string|max:1000',
            'letra' => 'nullable|string|max:1',
            'es_correcta' => 'boolean',
        ]);

        $pregunta = Pregunta::with('prueba')->find($request->id_pregunta);

        if (!$pregunta) {
            return response()->json(['message' => '❌ Pregunta no encontrada'], 404);
        }

        $user = Auth::user();
        $prueba = $pregunta->prueba;

        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json(['message' => '🚫 No autorizado'], 403);
        }

        $alt = Alternativa::create([
            'id_pregunta' => $request->id_pregunta,
            'texto_alternativa' => $request->texto_alternativa,
            'letra' => $request->letra,
            'es_correcta' => $request->es_correcta ?? false,
        ]);

        return response()->json([
            'message' => '✅ Alternativa creada',
            'data' => $alt
        ], 201);
    }

    /**
     * ✏️ Actualizar alternativa (PROTEGIDO)
     */
    public function update(Request $request, $id)
    {
        $alt = Alternativa::with('pregunta.prueba')->find($id);

        if (!$alt) {
            return response()->json(['message' => '❌ Alternativa no encontrada'], 404);
        }

        $user = Auth::user();
        $prueba = $alt->pregunta->prueba;

        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json(['message' => '🚫 No autorizado'], 403);
        }

        $request->validate([
            'texto_alternativa' => 'nullable|string|max:1000',
            'letra' => 'nullable|string|max:1',
            'es_correcta' => 'boolean',
        ]);

        $alt->update($request->all());

        return response()->json(['message' => '✅ Alternativa actualizada'], 200);
    }

    /**
     * 🗑️ Eliminar alternativa (PROTEGIDO)
     */
    public function destroy($id)
    {
        $alt = Alternativa::with('pregunta.prueba')->find($id);

        if (!$alt) {
            return response()->json(['message' => '❌ Alternativa no encontrada'], 404);
        }

        $user = Auth::user();
        $prueba = $alt->pregunta->prueba;

        if ($user->rol !== 'admin_profesor' && $prueba->id_profesor !== $user->id_profesor) {
            return response()->json(['message' => '🚫 No autorizado'], 403);
        }

        $alt->delete();

        return response()->json(['message' => '🗑️ Alternativa eliminada'], 200);
    }
}
 
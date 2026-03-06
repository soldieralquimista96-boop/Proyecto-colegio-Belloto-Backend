<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsuarioProfesor;
use App\Models\Asignatura;

class AsignaturaProfesorController extends Controller
{
    // 📋 1️⃣ Listar asignaturas de un profesor (ADMIN o PROFESOR)
    public function index($id_profesor)
    {
        $user = auth()->user();

        // ⭐ ADMIN → Ver asignaturas del profesor seleccionado
        if ($user->rol === 'admin_profesor') {

            $profesor = UsuarioProfesor::with('asignaturas')->findOrFail($id_profesor);

            return response()->json([
                'profesor' => [
                    'id_profesor' => $profesor->id_profesor,
                    'nombre_completo' => $profesor->nombre_completo,
                    'email' => $profesor->email,
                ],
                'asignaturas' => $profesor->asignaturas->map(function ($asig) {
                    return [
                        'id_asignatura' => $asig->id_asignatura,
                        'nombre_asignatura' => $asig->nombre_asignatura,
                        'descripcion' => $asig->descripcion,
                    ];
                }),
            ]);
        }

        // ⭐ PROFESOR NORMAL → solo sus asignaturas
        $profesor = UsuarioProfesor::with('asignaturas')->findOrFail($id_profesor);

        return response()->json([
            'profesor' => [
                'id_profesor' => $profesor->id_profesor,
                'nombre_completo' => $profesor->nombre_completo,
                'email' => $profesor->email,
            ],
            'asignaturas' => $profesor->asignaturas->map(function ($asig) {
                return [
                    'id_asignatura' => $asig->id_asignatura,
                    'nombre_asignatura' => $asig->nombre_asignatura,
                    'descripcion' => $asig->descripcion,
                ];
            }),
        ]);
    }

    // 👁️ 2️⃣ Mostrar asignatura específica
    public function show($id_profesor, $id_asignatura)
    {
        $user = auth()->user();

        // ⭐ ADMIN → puede ver cualquier asignatura
        if ($user->rol === 'admin_profesor') {
            return Asignatura::find($id_asignatura);
        }

        // ⭐ PROFESOR NORMAL
        $profesor = UsuarioProfesor::with([
            'asignaturas' => function ($query) use ($id_asignatura) {
                $query->where('asignaturas.id_asignatura', $id_asignatura);
            }
        ])->findOrFail($id_profesor);

        if ($profesor->asignaturas->isEmpty()) {
            return response()->json(['message' => 'Asignatura no asociada'], 404);
        }

        return $profesor->asignaturas->first();
    }

    // ➕ 3️⃣ Asignar asignaturas
    public function store(Request $request, $id_profesor)
    {
        $profesor = UsuarioProfesor::findOrFail($id_profesor);

        if ($request->has('id_asignatura')) {
            $request->validate([
                'id_asignatura' => 'exists:asignaturas,id_asignatura'
            ]);

            $profesor->asignaturas()->syncWithoutDetaching([
                $request->id_asignatura
            ]);
        }

        if ($request->has('id_asignaturas')) {
            $request->validate([
                'id_asignaturas' => 'array'
            ]);

            $profesor->asignaturas()->syncWithoutDetaching(
                $request->id_asignaturas
            );
        }

        return response()->json(['message' => 'Asignaciones guardadas']);
    }

    // 🔁 4️⃣ Update pivot
    public function updatePivot(Request $request, $id_profesor, $id_asignatura)
    {
        $request->validate([
            'nuevo_id_profesor' => 'nullable|exists:usuario_profesor,id_profesor',
            'nuevo_id_asignatura' => 'nullable|exists:asignaturas,id_asignatura',
        ]);

        $profesor = UsuarioProfesor::findOrFail($id_profesor);

        // ➖ Cambiar profesor asignado
        if ($request->filled('nuevo_id_profesor')) {
            $nuevoProfesor = UsuarioProfesor::findOrFail($request->nuevo_id_profesor);

            $profesor->asignaturas()->detach($id_asignatura);

            $nuevoProfesor->asignaturas()->syncWithoutDetaching([
                $id_asignatura
            ]);
        }

        // 🔄 Cambiar la asignatura
        if ($request->filled('nuevo_id_asignatura')) {
            $profesor->asignaturas()->detach($id_asignatura);

            $profesor->asignaturas()->syncWithoutDetaching([
                $request->nuevo_id_asignatura
            ]);
        }

        return response()->json(['message' => 'Relación actualizada']);
    }

    // ❌ 5️⃣ Eliminar relación
    public function destroy($id_profesor, $id_asignatura)
    {
        $profesor = UsuarioProfesor::findOrFail($id_profesor);

        $profesor->asignaturas()->detach($id_asignatura);

        return response()->json(['message' => 'Asignatura eliminada']);
    }

    // 📋 6️⃣ Listar todos los profesores y asignaturas
    public function indexGeneral()
    {
        $profesores = UsuarioProfesor::with('asignaturas')->get();

        return $profesores->map(function ($prof) {
            return [
                'id_profesor' => $prof->id_profesor,
                'nombre_profesor' => $prof->nombre_completo,
                'asignaturas' => $prof->asignaturas
            ];
        });
    }

    // 🔵 7️⃣ Listar asignaturas según rol (NUEVO para módulo Resultados)
    public function asignaturasSegunRol()
    {
        $user = auth()->user();

        // ⭐ ADMIN → ver TODAS las asignaturas
        if ($user->rol === 'admin_profesor') {
            return Asignatura::orderBy('nombre_asignatura')->get();
        }

        // ⭐ PROFESOR NORMAL → solo sus asignaturas
        $profesor = UsuarioProfesor::with('asignaturas')
            ->findOrFail($user->id_profesor);

        return $profesor->asignaturas->map(function ($a) {
            return [
                'id_asignatura' => $a->id_asignatura,
                'nombre_asignatura' => $a->nombre_asignatura,
                'descripcion' => $a->descripcion,
            ];
        });
    }
}
 
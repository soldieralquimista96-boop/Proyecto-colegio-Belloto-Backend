<?php 

namespace App\Http\Controllers;

use App\Models\RespuestaEstudiante;
use App\Models\Pregunta;
use App\Models\Prueba;
use Illuminate\Http\Request;

class RespuestaEstudianteController extends Controller
{
    // =======================================================
    // 1️⃣ GUARDAR RESPUESTA INDIVIDUAL
    // =======================================================
    public function store(Request $request)
    {
        $request->validate([
            'id_estudiante'   => 'required|integer',
            'id_prueba'       => 'required|integer',
            'id_pregunta'     => 'required|integer',
            'id_alternativa'  => 'required|integer',
        ]);

        $existente = RespuestaEstudiante::where('id_estudiante', $request->id_estudiante)
            ->where('id_prueba', $request->id_prueba)
            ->where('id_pregunta', $request->id_pregunta)
            ->first();

        if ($existente) {
            $existente->update([
                'id_alternativa' => $request->id_alternativa
            ]);

            return response()->json([
                'message' => 'Respuesta actualizada',
                'data' => $existente
            ], 200);
        }

        $nuevo = RespuestaEstudiante::create($request->all());

        return response()->json([
            'message' => 'Respuesta registrada correctamente',
            'data' => $nuevo
        ], 201);
    }

    // =======================================================
    // 2️⃣ GUARDADO MASIVO
    // =======================================================
    public function storeLote(Request $request)
    {
        $request->validate([
            'id_estudiante' => 'required|integer',
            'id_prueba'     => 'required|integer',
            'respuestas'    => 'required|array|min:1',
        ]);

        $guardadas = [];

        foreach ($request->respuestas as $resp) {

            $existente = RespuestaEstudiante::where('id_estudiante', $request->id_estudiante)
                ->where('id_prueba', $request->id_prueba)
                ->where('id_pregunta', $resp['id_pregunta'])
                ->first();

            if ($existente) {

                $existente->update([
                    'id_alternativa' => $resp['id_alternativa']
                ]);

                $guardadas[] = $existente;

            } else {

                $nuevo = RespuestaEstudiante::create([
                    'id_estudiante' => $request->id_estudiante,
                    'id_prueba'     => $request->id_prueba,
                    'id_pregunta'   => $resp['id_pregunta'],
                    'id_alternativa'=> $resp['id_alternativa'],
                ]);

                $guardadas[] = $nuevo;
            }
        }

        return response()->json([
            'message' => 'Respuestas guardadas correctamente',
            'total' => count($guardadas),
            'data' => $guardadas
        ]);
    }

    // =======================================================
    // 3️⃣ RESPUESTAS POR ESTUDIANTE (CORRECCIÓN)
    // =======================================================
    public function respuestasPorEstudiante($id_estudiante)
    {
        $id_prueba = request()->query('id_prueba');

        $query = RespuestaEstudiante::with([
            'alternativa',
            'pregunta.alternativas'
        ])
        ->where('id_estudiante', $id_estudiante);

        if ($id_prueba) {
            $query->where('id_prueba', $id_prueba);
        }

        $respuestas = $query->get();

        foreach ($respuestas as $resp) {
            if ($resp->pregunta) {
                $resp->pregunta->alternativa_correcta =
                    $resp->pregunta->alternativas->firstWhere('es_correcta', 1);
            }
        }

        return response()->json($respuestas);
    }

    // =======================================================
    // 4️⃣ RESPUESTAS POR PRUEBA
    // =======================================================
    public function respuestasPorPrueba($id_prueba)
    {
        return RespuestaEstudiante::with([
            'alternativa',
            'estudiante',
            'pregunta',
            'pregunta.alternativas'
        ])
        ->where('id_prueba', $id_prueba)
        ->get()
        ->map(function ($resp) {

            if ($resp->pregunta && $resp->pregunta->alternativas) {
                $resp->pregunta->alternativa_correcta =
                    $resp->pregunta->alternativas->firstWhere('es_correcta', 1);
            }

            return $resp;
        });
    }

    // =======================================================
    // 5️⃣ CALCULAR NOTA — CORREGIDO + NOTA MÍNIMA 2.0 < 28.5%
    // =======================================================
    public function calcularNota($id_prueba, $id_estudiante)
    {
        $prueba = Prueba::find($id_prueba);
        if (!$prueba) return response()->json(['message' => 'Prueba no encontrada'], 404);

        $puntajeTotal = $prueba->puntaje_total;

        $preguntas = Pregunta::where('id_prueba', $id_prueba)->get();
        $respuestas = RespuestaEstudiante::with('alternativa')
            ->where('id_prueba', $id_prueba)
            ->where('id_estudiante', $id_estudiante)
            ->get();

        $puntajeObtenido = 0;

        foreach ($preguntas as $preg) {

            $resp = $respuestas->firstWhere('id_pregunta', $preg->id_pregunta);

            if ($resp && $resp->alternativa && $resp->alternativa->es_correcta == 1) {
                $puntajeObtenido += $preg->puntaje_pregunta;
            }
        }

        // Porcentaje
        $porcentaje = ($puntajeTotal > 0)
            ? round(($puntajeObtenido / $puntajeTotal) * 100, 2)
            : 0;

        // ⭐ Cálculo basado en nota_max (normalmente 7.0)
        $notaFinal = ($puntajeTotal > 0)
            ? round(($puntajeObtenido / $puntajeTotal) * $prueba->nota_max, 1)
            : 1.0;

        // ==========================================================
        // ⭐⭐ REGLA ESPECIAL: NOTA FINAL MÍNIMA = 2.0 SI LOGRO < 28.5% ⭐⭐
        // ==========================================================
        if ($porcentaje < 28.5) {
            $notaFinal = 2.0;
        }

        // Estado final basado en nota ajustada
        $estado = $notaFinal >= 4.0 ? 'Aprobado' : 'Reprobado';

        return response()->json([
            'puntaje_total'      => $puntajeTotal,
            'puntaje_obtenido'   => $puntajeObtenido,
            'porcentaje'         => $porcentaje,
            'nota_final'         => $notaFinal,   // ⭐ YA APLICADA LA REGLA
            'estado'             => $estado,
            'puntaje_corte'      => $prueba->puntaje_corte,
        ]);
    }
}

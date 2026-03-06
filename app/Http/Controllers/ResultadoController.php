<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resultado;
use App\Models\Prueba;
use App\Models\Pregunta;
use App\Models\RespuestaEstudiante;
use Illuminate\Support\Facades\DB;

class ResultadoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * 📌 GENERAR RESULTADO PARA UN ESTUDIANTE
     */
    public function generarResultado(Request $request)
    {
        $request->validate([
            'id_prueba' => 'required|exists:pruebas,id_prueba',
            'id_estudiante' => 'required|exists:estudiantes,id_estudiante',
        ]);

        $idPrueba = $request->id_prueba;
        $idEstudiante = $request->id_estudiante;

        // Obtener prueba
        $prueba = Prueba::findOrFail($idPrueba);
        $puntajeTotal = $prueba->puntaje_total;

        // Validar curso del estudiante
        $estudianteCurso = DB::table('estudiantes')
            ->where('id_estudiante', $idEstudiante)
            ->value('id_curso');

        if ($estudianteCurso != $prueba->id_curso) {
            return response()->json([
                'message' => '❌ El estudiante no pertenece al curso de esta prueba.'
            ], 403);
        }

        // Obtener preguntas de la prueba
        $preguntas = Pregunta::where('id_prueba', $idPrueba)->get();

        $puntajeObtenido = 0;

        // Calcular puntaje obtenido
        foreach ($preguntas as $pregunta) {

            $respuesta = RespuestaEstudiante::where('id_prueba', $idPrueba)
                ->where('id_estudiante', $idEstudiante)
                ->where('id_pregunta', $pregunta->id_pregunta)
                ->first();

            if ($respuesta) {
                $alternativaCorrecta = $pregunta->alternativas()
                    ->where('es_correcta', 1)
                    ->first();

                if ($alternativaCorrecta &&
                    $respuesta->id_alternativa == $alternativaCorrecta->id_alternativa) {
                    $puntajeObtenido += $pregunta->puntaje_pregunta;
                }
            }
        }

        // Calcular porcentaje
        $porcentaje = $puntajeTotal > 0
            ? round(($puntajeObtenido / $puntajeTotal) * 100, 2)
            : 0;

        // Nivel de logro
        if ($porcentaje >= 85) $nivel = "Alto";
        elseif ($porcentaje >= 70) $nivel = "Medio";
        elseif ($porcentaje >= 57) $nivel = "Bajo";
        else $nivel = "Insuficiente";

        /**
         * ⭐ Fórmula de notas con regla del 28.5%
         */
        if ($puntajeTotal > 0) {
            $notaFinal = ($puntajeObtenido / $puntajeTotal) * $prueba->nota_max;
        } else {
            $notaFinal = 1;
        }

        $notaFinal = round($notaFinal, 1);

        // ⭐⭐ NUEVA REGLA — Nota mínima 2 si el logro es bajo
        if ($porcentaje < 28.5) {
            $notaFinal = 2.0;
        }

        // Estado aprobado
        $aprobado = $notaFinal >= 4.0 ? 1 : 0;

        // Guardar o actualizar resultado
        $resultado = Resultado::updateOrCreate(
            [
                'id_prueba' => $idPrueba,
                'id_estudiante' => $idEstudiante,
            ],
            [
                'puntaje_obtenido' => $puntajeObtenido,
                'puntaje_total' => $puntajeTotal,
                'porcentaje_logro' => $porcentaje,
                'nivel_logro' => $nivel,
                'nota_final' => $notaFinal,
                'aprobado' => $aprobado,
            ]
        );

        return response()->json([
            'mensaje' => 'Resultado generado correctamente',
            'resultado' => $resultado
        ], 200);
    }

    /**
     * 📌 RESULTADOS POR PRUEBA
     */
    public function resultadosPorPrueba($idPrueba)
    {
        return Resultado::where('id_prueba', $idPrueba)
            ->with(['estudiante'])
            ->get();
    }

    /**
     * 📌 RESULTADOS POR ESTUDIANTE
     */
    public function resultadosPorEstudiante($idEstudiante)
    {
        return Resultado::where('id_estudiante', $idEstudiante)
            ->with(['prueba'])
            ->get();
    }
}
 
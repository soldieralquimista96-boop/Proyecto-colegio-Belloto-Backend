<?php

use Illuminate\Support\Facades\Route;

// Controladores principales
use App\Http\Controllers\AuthUsuarioProfesorController;
use App\Http\Controllers\AsignaturaController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\AsignaturaProfesorController;
use App\Http\Controllers\CursoProfesorController;
use App\Http\Controllers\PruebaController;
use App\Http\Controllers\PreguntaController;
use App\Http\Controllers\AlternativaController;
use App\Http\Controllers\RespuestaEstudianteController;
use App\Http\Controllers\ResultadoController;
use App\Http\Controllers\RecuperacionController;
use App\Http\Controllers\CuentaController;


/*
|--------------------------------------------------------------------------
| 🔐 RECUPERACIÓN DE CUENTAS (SIN LOGIN)
|--------------------------------------------------------------------------
*/
Route::post('recuperar/preguntas', [RecuperacionController::class, 'obtenerPreguntas']);
Route::post('recuperar/validar',  [RecuperacionController::class, 'validarPreguntas']);
Route::post('recuperar/reset',    [RecuperacionController::class, 'resetPassword']);


/*
|--------------------------------------------------------------------------
| 🔐 REGISTRO Y LOGIN
|--------------------------------------------------------------------------
*/
Route::post('profesor/register', [AuthUsuarioProfesorController::class, 'register']);
Route::post('profesor/login',    [AuthUsuarioProfesorController::class, 'login']);


Route::middleware(['auth:sanctum'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | 👤 PERFIL + LOGOUT
    |--------------------------------------------------------------------------
    */
    Route::get('profesor/perfil',  [AuthUsuarioProfesorController::class, 'perfil']);
    Route::post('profesor/logout', [AuthUsuarioProfesorController::class, 'logout']);


    /*
    |--------------------------------------------------------------------------
    | 👤 RUTAS DE CUENTA (NUEVO)
    |--------------------------------------------------------------------------
    */
    Route::get('cuenta/perfil',        [CuentaController::class, 'perfil']);
    Route::put('cuenta/nombre',        [CuentaController::class, 'actualizarNombre']);
    Route::put('cuenta/password',      [CuentaController::class, 'actualizarPassword']);
    Route::put('cuenta/preguntas',     [CuentaController::class, 'actualizarPreguntas']);

    // 🔒 Validar contraseña antes de editar preguntas
    Route::post('cuenta/validar-password', [CuentaController::class, 'validarPassword']);


    /*
    |--------------------------------------------------------------------------
    | 🧩 PROFESOR-ASIGNATURA
    |--------------------------------------------------------------------------
    */
    Route::get('profesor/{id_profesor}/asignaturas',
        [AsignaturaProfesorController::class, 'index'])->whereNumber('id_profesor');

    Route::get('profesor/{id_profesor}/asignaturas/{id_asignatura}',
        [AsignaturaProfesorController::class, 'show'])
        ->whereNumber('id_profesor')->whereNumber('id_asignatura');

    Route::post('profesor/{id_profesor}/asignaturas',
        [AsignaturaProfesorController::class, 'store'])->whereNumber('id_profesor');

    Route::put('profesor/{id_profesor}/asignaturas/{id_asignatura}',
        [AsignaturaProfesorController::class, 'updatePivot'])
        ->whereNumber('id_profesor')->whereNumber('id_asignatura');

    Route::delete('profesor/{id_profesor}/asignaturas/{id_asignatura}',
        [AsignaturaProfesorController::class, 'destroy'])
        ->whereNumber('id_profesor')->whereNumber('id_asignatura');

    Route::get('profesores',             [AuthUsuarioProfesorController::class, 'index']);
    Route::get('profesores/asignaturas', [AsignaturaProfesorController::class, 'indexGeneral']);
    Route::get('asignaturas/segun-rol',  [AsignaturaProfesorController::class, 'asignaturasSegunRol']);


    /*
    |--------------------------------------------------------------------------
    | 🏫 CURSO-PROFESOR
    |--------------------------------------------------------------------------
    */
    Route::get('cursos/profesores',        [CursoProfesorController::class, 'index']);
    Route::get('curso/{id_curso}/profesores',
        [CursoProfesorController::class, 'profesoresPorCurso'])->whereNumber('id_curso');

    Route::get('profesor/{id_profesor}/cursos',
        [CursoProfesorController::class, 'cursosPorProfesor'])
        ->whereNumber('id_profesor');

    Route::post('curso/asignar-profesor', [CursoProfesorController::class, 'asignar']);

    Route::put('curso/{id_profesor}/{id_curso}',
        [CursoProfesorController::class, 'actualizar'])
        ->whereNumber('id_profesor')->whereNumber('id_curso');

    Route::delete('curso/{id_profesor}/{id_curso}',
        [CursoProfesorController::class, 'eliminar'])
        ->whereNumber('id_profesor')->whereNumber('id_curso');


    /*
    |--------------------------------------------------------------------------
    | 🏫 CURSOS (CON ARCHIVADO)
    |--------------------------------------------------------------------------
    */
    Route::get('cursos',                    [CursoController::class, 'index']);
    Route::get('cursos/{id}',               [CursoController::class, 'show'])->whereNumber('id');
    Route::get('cursos/{id_curso}/estudiantes',
        [CursoController::class, 'estudiantesPorCurso'])->whereNumber('id_curso');

    Route::get('cursos/activos',            [CursoController::class, 'activos']);
    Route::get('cursos/archivados',         [CursoController::class, 'archivados']);

    Route::middleware('rol.admin')->group(function () {
        Route::post('cursos',               [CursoController::class, 'store']);
        Route::put('cursos/{id}',           [CursoController::class, 'update'])->whereNumber('id');
        Route::delete('cursos/{id}',        [CursoController::class, 'destroy'])->whereNumber('id');
        Route::put('cursos/{id}/archivar',  [CursoController::class, 'archivar'])->whereNumber('id');
        Route::put('cursos/{id}/restaurar', [CursoController::class, 'restaurar'])->whereNumber('id');
    });


    /*
    |--------------------------------------------------------------------------
    | 📘 ASIGNATURAS
    |--------------------------------------------------------------------------
    */
    Route::get('asignaturas',        [AsignaturaController::class, 'index']);
    Route::get('asignaturas/todas',  [AsignaturaController::class, 'todas']);
    Route::get('asignaturas/{id}',   [AsignaturaController::class, 'show'])->whereNumber('id');

    Route::middleware('rol.admin')->group(function () {
        Route::post('asignaturas',         [AsignaturaController::class, 'store']);
        Route::put('asignaturas/{id}',     [AsignaturaController::class, 'update'])->whereNumber('id');
        Route::delete('asignaturas/{id}',  [AsignaturaController::class, 'destroy'])->whereNumber('id');
    });


    /*
    |--------------------------------------------------------------------------
    | 🎓 ESTUDIANTES
    |--------------------------------------------------------------------------
    */
    Route::get('estudiantes',               [EstudianteController::class, 'index']);
    Route::get('estudiantes/{id}',          [EstudianteController::class, 'show'])->whereNumber('id');
    Route::get('estudiantes/curso/{id}',    [EstudianteController::class, 'estudiantesPorCurso'])
        ->whereNumber('id');

    Route::middleware('rol.admin')->group(function () {
        Route::post('estudiantes',         [EstudianteController::class, 'store']);
        Route::put('estudiantes/{id}',     [EstudianteController::class, 'update'])->whereNumber('id');
        Route::delete('estudiantes/{id}',  [EstudianteController::class, 'destroy'])->whereNumber('id');
    });


    /*
    |--------------------------------------------------------------------------
    | 🧾 PRUEBAS (CON ARCHIVADO)
    |--------------------------------------------------------------------------
    */
    Route::get('pruebas',                     [PruebaController::class, 'index']);
    Route::get('pruebas/{id}',                [PruebaController::class, 'show'])->whereNumber('id');
    Route::post('pruebas',                    [PruebaController::class, 'store']);
    Route::put('pruebas/{id}',                [PruebaController::class, 'update'])->whereNumber('id');
    Route::delete('pruebas/{id}',             [PruebaController::class, 'destroy'])->whereNumber('id');

    Route::put('pruebas/{id}/cambiar',        [PruebaController::class, 'cambiarCursoAsignatura'])
        ->whereNumber('id');

    Route::get('pruebas/profesor/{id_profesor}',
        [PruebaController::class, 'porProfesor'])->whereNumber('id_profesor');

    // ⭐ NUEVAS RUTAS DE ARCHIVADO
    Route::put('pruebas/{id}/archivar',  [PruebaController::class, 'archivar'])->whereNumber('id');
    Route::put('pruebas/{id}/restaurar', [PruebaController::class, 'restaurar'])->whereNumber('id');


    /*
    |--------------------------------------------------------------------------
    | 🧠 PREGUNTAS
    |--------------------------------------------------------------------------
    */
    Route::get('preguntas/{id_prueba}',       [PreguntaController::class, 'index'])
        ->whereNumber('id_prueba');

    Route::get('pruebas/{id_prueba}/preguntas',
        [PreguntaController::class, 'index'])->whereNumber('id_prueba');

    Route::get('pregunta/{id_pregunta}',      [PreguntaController::class, 'show'])
        ->whereNumber('id_pregunta');

    Route::post('preguntas',                  [PreguntaController::class, 'store']);
    Route::put('preguntas/{id_pregunta}',     [PreguntaController::class, 'update'])
        ->whereNumber('id_pregunta');

    Route::delete('preguntas/{id_pregunta}',  [PreguntaController::class, 'destroy'])
        ->whereNumber('id_pregunta');


    /*
    |--------------------------------------------------------------------------
    | 🧩 ALTERNATIVAS
    |--------------------------------------------------------------------------
    */
    Route::get('preguntas/{id_pregunta}/alternativas',
        [AlternativaController::class, 'porPregunta'])->whereNumber('id_pregunta');

    Route::get('alternativas',               [AlternativaController::class, 'index']);
    Route::post('alternativas',              [AlternativaController::class, 'store']);
    Route::get('alternativas/{id}',          [AlternativaController::class, 'show'])->whereNumber('id');
    Route::put('alternativas/{id}',          [AlternativaController::class, 'update'])->whereNumber('id');
    Route::delete('alternativas/{id}',        [AlternativaController::class, 'destroy'])->whereNumber('id');


    /*
    |--------------------------------------------------------------------------
    | 📝 RESPUESTAS ESTUDIANTES
    |--------------------------------------------------------------------------
    */
    Route::post('respuestas-estudiantes',         [RespuestaEstudianteController::class, 'store']);
    Route::post('respuestas-estudiantes/lote',    [RespuestaEstudianteController::class, 'storeLote']);

    Route::get('respuestas-estudiante/{id_estudiante}',
        [RespuestaEstudianteController::class, 'respuestasPorEstudiante'])
        ->whereNumber('id_estudiante');

    Route::get('respuestas-prueba/{id_prueba}',
        [RespuestaEstudianteController::class, 'respuestasPorPrueba'])
        ->whereNumber('id_prueba');

    Route::get('pruebas/{id_prueba}/estudiante/{id_estudiante}/nota',
        [RespuestaEstudianteController::class, 'calcularNota'])
        ->whereNumber('id_estudiante')->whereNumber('id_prueba');


    /*
    |--------------------------------------------------------------------------
    | 📊 RESULTADOS
    |--------------------------------------------------------------------------
    */
    Route::post('resultado/generar',            [ResultadoController::class, 'generarResultado']);

    Route::get('resultados/prueba/{id_prueba}',
        [ResultadoController::class, 'resultadosPorPrueba'])
        ->whereNumber('id_prueba');

    Route::get('resultados/estudiante/{id_estudiante}',
        [ResultadoController::class, 'resultadosPorEstudiante'])
        ->whereNumber('id_estudiante');

    Route::get('resultados/historial/{id_estudiante}/{id_asignatura}',
        [ResultadoController::class, 'historial'])
        ->whereNumber('id_estudiante')->whereNumber('id_asignatura');
});
 
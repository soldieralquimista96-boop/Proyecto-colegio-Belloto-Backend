<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RespuestaEstudiante extends Model
{
    protected $table = 'respuestas_estudiantes';
    protected $primaryKey = 'id_respuesta_estudiante';
    public $timestamps = false;

    protected $fillable = [
        'id_estudiante',
        'id_prueba',
        'id_pregunta',
        'id_alternativa'
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante');
    }

    public function prueba()
    {
        return $this->belongsTo(Prueba::class, 'id_prueba');
    }

    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class, 'id_pregunta');
    }

    public function alternativa()
    {
        return $this->belongsTo(Alternativa::class, 'id_alternativa')
            ->withDefault([
                'texto_alternativa' => 'Respuesta omitida',
                'es_correcta' => 0,
                'letra' => null
            ]);
    }
}

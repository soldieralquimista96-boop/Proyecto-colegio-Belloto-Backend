<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resultado extends Model
{
    use HasFactory;

    protected $table = 'resultados';
    protected $primaryKey = 'id_resultado';

    protected $fillable = [
        'id_prueba',
        'id_estudiante',
        'puntaje_obtenido',
        'puntaje_total',
        'porcentaje_logro',
        'nivel_logro',
        'nota_final',
        'aprobado'
    ];

    /* ============================
       RELACIONES
       ============================ */

    // Resultado pertenece a una prueba
    public function prueba()
    {
        return $this->belongsTo(Prueba::class, 'id_prueba', 'id_prueba');
    }

    // Resultado pertenece a un estudiante
    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante', 'id_estudiante');
    }
}
 
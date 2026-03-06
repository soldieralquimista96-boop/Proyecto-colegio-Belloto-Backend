<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pregunta extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'preguntas';

    // Clave primaria
    protected $primaryKey = 'id_pregunta';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'id_prueba',
        'texto_pregunta',
        'numero_pregunta',
        'puntaje_pregunta'
    ];

    // 🔗 Relación con la tabla 'pruebas'
    public function prueba()
    {
        return $this->belongsTo(Prueba::class, 'id_prueba', 'id_prueba')
                    ->with('profesor');
    }

    // 🔗 RELACIÓN FALTANTE (OBLIGATORIA)
    public function alternativas()
    {
        return $this->hasMany(Alternativa::class, 'id_pregunta', 'id_pregunta');
    }
}
 
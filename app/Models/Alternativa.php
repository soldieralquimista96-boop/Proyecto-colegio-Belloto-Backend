<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alternativa extends Model
{
    use HasFactory;

    protected $table = 'alternativas';
    protected $primaryKey = 'id_alternativa';

    protected $fillable = [
        'id_pregunta',
        'texto_alternativa',
        'es_correcta',
        'letra'
    ];

    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class, 'id_pregunta', 'id_pregunta');
    }

    public function respuestasEstudiantes()
    {
        return $this->hasMany(RespuestaEstudiante::class, 'id_alternativa', 'id_alternativa');
    }
}
 
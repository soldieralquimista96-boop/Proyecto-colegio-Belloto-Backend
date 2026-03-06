<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prueba extends Model
{
    use HasFactory;

    protected $table = 'pruebas';
    protected $primaryKey = 'id_prueba';

    protected $fillable = [
        'titulo',
        'descripcion',
        'fecha',
        'id_asignatura',
        'id_curso',
        'id_profesor',
        'puntaje_total',
        'nota_min',
        'nota_max',
        'archivada', // 👈 AGREGADO
    ];

    public function asignatura()
    {
        return $this->belongsTo(Asignatura::class, 'id_asignatura', 'id_asignatura');
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'id_curso', 'id_curso');
    }

    public function profesor()
    {
        return $this->belongsTo(UsuarioProfesor::class, 'id_profesor', 'id_profesor');
    }

    public function preguntas()
    {
        return $this->hasMany(Pregunta::class, 'id_prueba', 'id_prueba');
    }
}
 
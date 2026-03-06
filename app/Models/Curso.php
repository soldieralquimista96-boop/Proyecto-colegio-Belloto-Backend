<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Estudiante;
use App\Models\UsuarioProfesor;

class Curso extends Model
{
    use HasFactory;

    protected $table = 'cursos';
    protected $primaryKey = 'id_curso';
    public $timestamps = true;

    protected $fillable = [
        'nombre_curso',
        'nivel',
        'anio',
        'descripcion',
        'archivado', // 🟢 NUEVO
    ];

    protected $casts = [
        'archivado' => 'boolean', // 🟢 NUEVO
    ];

    // ⭐ Relación con estudiantes (1 curso → muchos estudiantes)
    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class, 'id_curso');
    }

    // ⭐ Relación con profesores (Muchos a Muchos)
    public function profesores()
    {
        return $this->belongsToMany(
            UsuarioProfesor::class,   // Modelo relacionado
            'curso_profesor',         // Tabla pivote
            'id_curso',               // Clave local
            'id_profesor'             // Clave externa
        )->withTimestamps();
    }
}
 
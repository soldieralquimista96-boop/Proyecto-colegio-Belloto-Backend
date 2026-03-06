<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsignaturaProfesor extends Model
{
    use HasFactory;

    protected $table = 'asignatura_profesor';
    protected $primaryKey = 'id_asignatura_profesor';
    public $timestamps = true; // ✅ tu tabla los tiene

    protected $fillable = [
        'id_asignatura',
        'id_profesor',
    ];

    // 🔗 Relación con Asignatura
    public function asignatura()
    {
        return $this->belongsTo(Asignatura::class, 'id_asignatura', 'id_asignatura');
    }

    // 🔗 Relación con Profesor (usuario_profesor)
    public function profesor()
    {
        return $this->belongsTo(UsuarioProfesor::class, 'id_profesor', 'id_profesor');
    }
}
 
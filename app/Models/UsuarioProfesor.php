<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class UsuarioProfesor extends Authenticatable
{
    use HasApiTokens, HasFactory;

    protected $table = 'usuario_profesor';
    protected $primaryKey = 'id_profesor';
    public $timestamps = true;

    /**
     * Campos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'nombre_completo',
        'email',
        'password',
        'rut',
        'fecha_nacimiento',
        'telefono',
        'sexo',
        'rol',

        // 🔥 NUEVOS CAMPOS PARA RECUPERACIÓN
        'pregunta1',
        'respuesta1',
        'pregunta2',
        'respuesta2',
    ];

    /**
     * Campos ocultos (por seguridad).
     */
    protected $hidden = [
        'password',
        'respuesta1',
        'respuesta2',
    ];

    /**
     * Relación: profesor → asignaturas
     */
    public function asignaturas()
    {
        return $this->belongsToMany(
            Asignatura::class,
            'asignatura_profesor',
            'id_profesor',
            'id_asignatura'
        )->withTimestamps();
    }

    /**
     * Relación: profesor → cursos
     */
    public function cursos()
    {
        return $this->belongsToMany(
            Curso::class,
            'curso_profesor',
            'id_profesor',
            'id_curso'
        )->withTimestamps();
    }
}
 
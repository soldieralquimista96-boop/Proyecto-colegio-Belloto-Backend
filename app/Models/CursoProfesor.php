<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo pivote: CursoProfesor
 * ---------------------------------------
 * - Tabla: curso_profesor
 * - PK: id_curso_profesor (auto-incremental)
 * - FKs:
 *      id_curso      -> cursos.id_curso
 *      id_profesor   -> usuario_profesor.id_profesor
 * - Timestamps: created_at, updated_at
 *
 * Si agregas más columnas en el pivote (ej. rol_en_curso, observacion),
 * recuerda incluirlas en $fillable y en withPivot() de las relaciones belongsToMany.
 */
class CursoProfesor extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla.
     *
     * @var string
     */
    protected $table = 'curso_profesor';

    /**
     * Clave primaria.
     *
     * @var string
     */
    protected $primaryKey = 'id_curso_profesor';

    /**
     * La PK es incremental (porque usaste $table->id()).
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * Tipo de la PK.
     *
     * @var string
     */
    protected $keyType = 'int';

    /**
     * La tabla tiene created_at y updated_at.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * Atributos asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_profesor',
        'id_curso',
        // 'rol_en_curso',
        // 'observacion',
    ];

    /**
     * Relaciones
     * ----------
     */

    /**
     * Profesor asociado (usuario_profesor).
     */
    public function profesor()
    {
        return $this->belongsTo(UsuarioProfesor::class, 'id_profesor', 'id_profesor');
    }

    /**
     * Curso asociado (cursos).
     */
    public function curso()
    {
        return $this->belongsTo(Curso::class, 'id_curso', 'id_curso');
    }

    /**
     * Scopes útiles
     * -------------
     */

    /**
     * Filtra por par (profesor, curso).
     */
    public function scopePair($query, int $idProfesor, int $idCurso)
    {
        return $query->where('id_profesor', $idProfesor)
                     ->where('id_curso', $idCurso);
    }
}
 

 
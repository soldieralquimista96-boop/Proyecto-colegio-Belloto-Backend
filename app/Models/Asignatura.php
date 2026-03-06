<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asignatura extends Model
{
    use HasFactory;

    protected $table = 'asignaturas';
    protected $primaryKey = 'id_asignatura';
    public $timestamps = true;

    protected $fillable = [
        'nombre_asignatura',
        'descripcion',
    ];
    
    public function profesores()
    {
        return $this->belongsToMany(
            UsuarioProfesor::class,
            'asignatura_profesor',
            'id_asignatura',
            'id_profesor'
        )->withTimestamps(); //sacar esto si da error 
    }
  


}


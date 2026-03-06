<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * 🌐 Controlador base del proyecto Colegio Belloto
 * -------------------------------------------------
 * Este archivo da acceso a middleware(), authorize(), validate(), etc.
 * Todos tus controladores (PruebaController, CursoController, etc.)
 * deben extender esta clase.
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
 
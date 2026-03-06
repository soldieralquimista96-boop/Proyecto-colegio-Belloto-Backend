<?php

namespace App\Http\Controllers;

use App\Models\UsuarioProfesor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthUsuarioProfesorController extends Controller
{
    /**
     * 📘 Registrar un nuevo profesor (CON PREGUNTAS DE SEGURIDAD)
     */
    public function register(Request $request)
    {
        $request->validate([
            'nombre_completo'   => 'required|string|max:100',
            'email'             => 'required|string|email|max:100|unique:usuario_profesor,email',
            'password'          => 'required|string|min:6',
            'rut'               => 'required|string|max:20|unique:usuario_profesor,rut',
            'fecha_nacimiento'  => 'nullable|date',
            'telefono'          => 'nullable|string|max:20',
            'sexo'              => 'nullable|in:M,F',
            'rol'               => 'nullable|in:admin_profesor,profesor',

            // 🔥 Nuevas validaciones
            'pregunta1'         => 'required|string|max:255',
            'respuesta1'        => 'required|string|max:255',
            'pregunta2'         => 'required|string|max:255',
            'respuesta2'        => 'required|string|max:255',
        ]);

        $profesor = UsuarioProfesor::create([
            'nombre_completo'   => $request->nombre_completo,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'rut'               => $request->rut,
            'fecha_nacimiento'  => $request->fecha_nacimiento,
            'telefono'          => $request->telefono,
            'sexo'              => $request->sexo,
            'rol'               => $request->rol ?? 'profesor',

            // 🔥 Guardamos preguntas y respuestas hasheadas
            'pregunta1'         => $request->pregunta1,
            'respuesta1'        => Hash::make($request->respuesta1),
            'pregunta2'         => $request->pregunta2,
            'respuesta2'        => Hash::make($request->respuesta2),
        ]);

        return response()->json([
            'message'  => 'Profesor registrado correctamente ✅',
            'profesor' => $profesor,
        ], 201);
    }

    /**
     * 🔐 Login del profesor.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $profesor = UsuarioProfesor::where('email', $request->email)->first();

        if (!$profesor || !Hash::check($request->password, $profesor->password)) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        // 🔑 Crear token Sanctum
        $token = $profesor->createToken('token_profesor')->plainTextToken;

        return response()->json([
            'message'  => 'Login correcto ✅',
            'token'    => $token,
            'rol'      => $profesor->rol,
            'usuario'  => [
                'id_profesor'     => $profesor->id_profesor,
                'nombre_completo' => $profesor->nombre_completo,
                'email'           => $profesor->email,
                'rut'             => $profesor->rut,
                'fecha_nacimiento'=> $profesor->fecha_nacimiento,
                'telefono'        => $profesor->telefono,
                'sexo'            => $profesor->sexo,
                'rol'             => $profesor->rol,
                'created_at'      => $profesor->created_at,
                'updated_at'      => $profesor->updated_at,
            ]
        ]);
    }

    /**
     * 👤 Perfil del profesor autenticado
     */
    public function perfil(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'id_profesor'     => $user->id_profesor,
            'nombre_completo' => $user->nombre_completo,
            'email'           => $user->email,
            'rut'             => $user->rut,
            'fecha_nacimiento'=> $user->fecha_nacimiento,
            'telefono'        => $user->telefono,
            'sexo'            => $user->sexo,
            'rol'             => $user->rol,
            'created_at'      => $user->created_at,
            'updated_at'      => $user->updated_at,
        ]);
    }

    /**
     * 🚪 Logout del profesor.
     */
    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }

        return response()->json(['message' => 'Logout exitoso ✔️']);
    }

    /**
     * 📋 Listar profesores
     */
    public function index()
    {
        $profesores = UsuarioProfesor::select('id_profesor', 'nombre_completo', 'rol')->get();
        return response()->json($profesores);
    }
}
 
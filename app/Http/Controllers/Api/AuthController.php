<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'rut'        => 'required|string|max:20|unique:Usuarios,rut',
                'nombre'     => 'required|string|max:100',
                'apellido'   => 'required|string|max:100',
                'contrasena' => 'required|string|min:6',
            ],
            [
                'rut.required'        => 'El RUT es obligatorio.',
                'rut.unique'          => 'Este RUT ya se encuentra registrado.',
                'nombre.required'     => 'El nombre es obligatorio.',
                'apellido.required'   => 'El apellido es obligatorio.',
                'contrasena.required' => 'La contraseña es obligatoria.',
                'contrasena.min'      => 'La contraseña debe tener al menos 6 caracteres.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Errores de validación',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $usuario = new Usuario();
        $usuario->rut      = $data['rut'];
        $usuario->nombre   = $data['nombre'];
        $usuario->apellido = $data['apellido'];
        $usuario->setContrasena($data['contrasena']);
        $usuario->save();

        $token = $usuario->generateToken();

        return response()->json([
            'message' => 'Usuario registrado correctamente',
            'user'    => [
                'id'     => $usuario->id,
                'rut'    => $usuario->rut,
                'nombre' => $usuario->nombre,
            ],
            'token'   => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'rut'        => 'required|string',
                'contrasena' => 'required|string',
            ],
            [
                'rut.required'        => 'El RUT es obligatorio.',
                'contrasena.required' => 'La contraseña es obligatoria.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Errores de validación',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $usuario = Usuario::where('rut', $data['rut'])->first();

        if (! $usuario || ! Hash::check($data['contrasena'], $usuario->contrasena)) {
            return response()->json([
                'message' => 'Rut o Contraseña incorrectos',
            ], 401);
        }

        $token = $usuario->generateToken();

        return response()->json([
            'message' => 'Login correcto',
            'user'    => [
                'id'     => $usuario->id,
                'rut'    => $usuario->rut,
                'nombre' => $usuario->nombre,
            ],
            'token'   => $token,
        ]);
    }
}

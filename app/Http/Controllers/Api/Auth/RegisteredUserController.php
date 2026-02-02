<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombres'       => ['required','string','max:100'],
            'apellidos'     => ['required','string','max:100'],
            'correo'        => ['required','email:rfc,dns','max:191','unique:usuarios,correo'],
            'nombreusuario' => ['required','string','max:60','unique:usuarios,nombreusuario'],
            'telefono'      => ['required','string','max:30','unique:usuarios,telefono'],
            'password'      => ['required','string','min:8','confirmed'],
        ], [
            // 👇 mensaje claro para el usuario
            'correo.email'   => 'Correo inválido o dominio no válido (revisa que el dominio exista).',
            'correo.unique'  => 'Este correo ya está registrado.',
        ]);

        $user = Usuario::create([
            'idrol'         => 1,
            'nombres'       => $data['nombres'],
            'apellidos'     => $data['apellidos'],
            'correo'        => $data['correo'],
            'nombreusuario' => $data['nombreusuario'],
            'telefono'      => $data['telefono'],
            'password'      => Hash::make($data['password']),
        ]);

        return response()->json([
            'ok'      => true,
            'message' => 'Usuario registrado correctamente.',
            'user'    => [
                'idusuario' => $user->idusuario,
                'nombre'    => $user->nombres . ' ' . $user->apellidos,
                'correo'    => $user->correo,
                'rol'       => $user->rolRel->nombre ?? null,
            ]
        ], 201);
    }
}

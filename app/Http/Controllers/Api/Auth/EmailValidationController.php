<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmailValidationController extends Controller
{
    /**
     * Validar correo (formato + DNS real) sin registrar usuario
     */
    public function validateEmail(Request $request)
    {
        $request->validate([
            // email:rfc,dns valida formato + que el dominio exista y tenga DNS válido
            'correo' => ['required', 'email:rfc,dns', 'max:191'],
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Correo válido.',
        ], 200);
    }
}

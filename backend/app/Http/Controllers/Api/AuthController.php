<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // MOCK (sem banco)
        if ($email === 'medico@teste.com' && $password === '123456') {
            return response()->json([
                'token' => 'fake-token-123',
                'user' => [
                    'id' => 1,
                    'name' => 'Dr. João',
                    'email' => $email,
                    'specialty' => 'Clinico Geral'
                ]
            ]);
        }

        return response()->json([
            'message' => 'Credenciais inválidas'
        ], 401);
    }
}
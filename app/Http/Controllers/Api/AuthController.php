<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
            'tipo'     => 'nullable|string'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['mensaje' => 'Credenciales incorrectas'], 401);
        }

        // --- LÓGICA CORREGIDA DE PERMISOS ---
        // 1. Si el usuario es 'admin' en la base de datos, tiene acceso total.
        // 2. Si no es admin, filtramos por el tipo enviado en la petición.
        
        if (isset($user->role) && $user->role === 'admin') {
            $abilities = ['ver', 'crear', 'editar', 'eliminar'];
        } elseif ($request->tipo === 'lectura') {
            $abilities = ['ver'];
        } else {
            $abilities = ['ver', 'crear']; // Usuario estándar
        }

        $token = $user->createToken('api-token', $abilities)->plainTextToken;

        return response()->json([
            'usuario'   => $user,
            'token'     => $token,
            'permisos'  => $abilities
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['mensaje' => 'Sesión cerrada']);
    }

    public function perfil(Request $request)
    {
        return response()->json($request->user());
    }
}
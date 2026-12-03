<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class JetonController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'appareil' => ['required', 'string', 'max:255'],
        ]);

        $user = User::query()->where('email', $donnees['email'])->first();

        if ($user === null || ! Hash::check($donnees['password'], $user->password)) {
            return response()->json([
                'message' => 'Les identifiants fournis sont incorrects.',
            ], 422);
        }

        return response()->json([
            'jeton' => $user->createToken($donnees['appareil'])->plainTextToken,
        ], 201);
    }
}

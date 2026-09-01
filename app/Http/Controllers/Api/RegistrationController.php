<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class RegistrationController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                "regex:/^(?=(?:.*[A-Za-z]){3,})[A-Za-z][A-Za-z0-9 .'-]*$/",
            ],
            'mail' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,mail',
                "regex:/^(?=[^@]*[A-Za-z][^@]*[A-Za-z][^@]*[A-Za-z][^@]*[A-Za-z][^@]*[A-Za-z])[^@\s]+@[^@\s]+\.[^@\s]+$/",
            ],
            'pass' => ['required', 'string', 'min:8', 'regex:/[A-Za-z]/'],
            'confirmPassword' => ['required', 'string', 'same:pass'],
            'phNum' => ['required', 'string', 'max:20'],
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'mail' => $validated['mail'],
            'pass' => $validated['pass'],
            'confirmPassword' => $validated['confirmPassword'],
            'phNum' => $validated['phNum'],
        ]);

        $defaultRole = Role::findOrCreate('user', 'web');
        $user->assignRole($defaultRole);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        $token = null;

        if (method_exists($user, 'createToken')) {
            $token = $user->createToken('frontend')->plainTextToken;
        }

        return response()->json([
            'message' => 'Registration successful.',
            'user' => $user,
            'access_token' => $token,
            'token_type' => $token ? 'Bearer' : null,
        ], 201);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // POST /api/login
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
            'device'   => ['nullable', 'string', 'max:255'],
            // device = where the token is used: 'iPhone 15', 'Chrome on Mac'
        ]);

        // Find the user
        $user = User::where('email', $request->email)->first();

        // Check credentials
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Check if account is active
        if (! $user->is_active) {
            return response()->json([
                'message' => 'Your account has been deactivated.',
            ], 403);
        }

        // Create a token
        // The name identifies which device/app the token belongs to
        $token = $user->createToken(
            name: $request->device ?? 'api-token',
            abilities: ['*'], // all abilities — narrow this per use case
        );

        // Load profile for the response
        $user->load('profile');

        return response()->json([
            'token' => $token->plainTextToken,
            // plainTextToken = '1|abc123...' — only available right now
            // After this response it's gone — the DB stores the hash only
            'user'  => [
                'id'       => $user->id,
                'name'     => $user->name,
                'email'    => $user->email,
                'username' => $user->profile?->username,
                'avatar'   => $user->avatar_url,
                'role'     => $user->role->value,
            ],
        ]);
    }


    // POST /api/register
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'device'   => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create($validated);

        event(new Registered($user));

        $token = $user->createToken($request->device ?? 'api-token');

        $user->load('profile');

        return response()->json([
            'token' => $token->plainTextToken,
            'user'  => [
                'id'       => $user->id,
                'name'     => $user->name,
                'email'    => $user->email,
                'username' => $user->profile?->username,
                'avatar'   => $user->avatar_url,
                'role'     => $user->role->value,
            ],
        ], 201);
    }

     // GET /api/user
    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('profile');

        return response()->json([
            'id'         => $user->id,
            'name'       => $user->name,
            'email'      => $user->email,
            'username'   => $user->profile?->username,
            'avatar'     => $user->avatar_url,
            'role'       => $user->role->value,
            'is_admin'   => $user->is_admin,
            'is_editor'  => $user->is_editor,
            'verified'   => $user->hasVerifiedEmail(),
            'created_at' => $user->created_at->toISOString(),
        ]);
    }

     // POST /api/logout — revoke current token only
    public function logout(Request $request): JsonResponse
    {
        // currentAccessToken() = the token used in this request
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }

    // POST /api/logout-all — revoke ALL tokens (all devices)
    public function logoutAll(Request $request): JsonResponse
    {
        // tokens() = all tokens belonging to this user
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logged out from all devices.',
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(string $username): JsonResponse
{
    $profile = Profile::with('user')
                        ->where('username', $username)
                        ->firstOrFail();
    return response()->json([
        'user' => [
            'id' => $profile->user->id,
            'username' => $profile->username,
            'name' => $profile->user->name,
            'avatar_url' => $profile->user->avatar_url,
        ],
    ]);
}
}

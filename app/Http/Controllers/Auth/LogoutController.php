<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Handle the incoming request.
     */

    // POST /logout
    public function __invoke(Request $request): RedirectResponse
    {
        // 1. Log out — removes user from session
        Auth::logout();

        // 2. Invalidate the session — destroys ALL session data
        // This prevents the old session data from being reused
        $request->session()->invalidate();

        // 3. Regenerate CSRF token — old token is now invalid
        // Prevents CSRF token reuse after logout
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

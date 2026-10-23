<?php

// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Basic stats — enough to make the page useful right now
        $stats = [
            'users'    => User::count(),
            'posts'    => Post::count(),
            'published'=> Post::published()->count(),
            'pending'  => Post::pending()->count(),
            'comments' => Comment::count(),
            'unread'   => Comment::pending()->count(),
        ];

        $recentPosts = Post::with('author')
                           ->latest()
                           ->take(5)
                           ->get();

        $recentUsers = User::with('profile')
                           ->latest()
                           ->take(5)
                           ->get();

        return view('admin.dashboard', compact('stats', 'recentPosts', 'recentUsers'));
    }
}
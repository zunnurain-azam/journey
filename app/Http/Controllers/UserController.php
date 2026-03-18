<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use App\Models\HeroCard;

class UserController extends Controller
{
    /**
     * Simple welcome / landing page (no blog posts)
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Blog listing page (/blogs) - shows all posts, newest first
     */
    public function blogs()
    {
        $posts = Post::orderBy('created_at', 'desc')->get();
        return view('blogs', compact('posts'));
    }

    /**
     * Single post view
     */
    public function showFullPost($id)
    {
        $post = Post::findOrFail($id);
        return view('fullpost', compact('post'));
    }

    /**
     * Authenticated user dashboard
     */
    public function home(Request $request)
    {
        if ($request->user()->usertype === 'user') {
            return view('dashboard');
        }

        return redirect()->route('admin.dashboard');
    }

    /**
     * Admin dashboard redirect logic (can be removed if not needed here)
     */
    public function adminIndex(Request $request)
    {
        if ($request->user()->usertype === 'admin') {
            return view('admin.dashboard');
        }

        return redirect()->route('dashboard');
    }
}
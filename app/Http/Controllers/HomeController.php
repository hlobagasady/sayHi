<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            return redirect()->route('admin.dashboard');
        }

        $latestPosts = Post::published()
                        ->latest('published_at')
                        ->take(3)
                        ->get();

        $portfolios  = Portfolio::featured()->take(5)->get(); // tambah ini

        return view('home', compact('latestPosts', 'portfolios'));
    }
}
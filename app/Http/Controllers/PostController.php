<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $query = Post::published()->latest('published_at');

        // Filter by category
        if (request('category')) {
            $query->where('category', request('category'));
        }

        $posts = $query->paginate(4); // 1 featured + 6 grid

        // Ambil semua kategori unik untuk filter bar
        $categories = Post::published()
                        ->whereNotNull('category')
                        ->distinct()
                        ->pluck('category');

        return view('posts.index', compact('posts', 'categories'));
    }

    public function show(Post $post)
    {
        abort_if(!$post->is_published, 404);

        return view('posts.show', compact('post'));
    }
}
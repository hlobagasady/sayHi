<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::orderBy('order')->orderByDesc('created_at')->paginate(10);
        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create()
    {
        return view('admin.portfolios.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|max:10240',
            'url'         => 'nullable|url',
            'github_url'  => 'nullable|url',
            'tech_stack'  => 'nullable|string',
            'category'    => 'nullable|string|max:100',
            'order'       => 'nullable|integer',
            'is_featured' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('portfolios', 'public');
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['order']       = $request->input('order', 0);

        Portfolio::create($validated);

        return redirect()->route('admin.portfolios.index')
                         ->with('success', 'Portfolio berhasil ditambahkan!');
    }

    public function edit(Portfolio $portfolio)
    {
        return view('admin.portfolios.edit', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|max:10240',
            'url'         => 'nullable|url',
            'github_url'  => 'nullable|url',
            'tech_stack'  => 'nullable|string',
            'category'    => 'nullable|string|max:100',
            'order'       => 'nullable|integer',
            'is_featured' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('portfolios', 'public');
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['order']       = $request->input('order', 0);

        $portfolio->update($validated);

        return redirect()->route('admin.portfolios.index')
                         ->with('success', 'Portfolio berhasil diupdate!');
    }

    public function destroy(Portfolio $portfolio)
    {
        $portfolio->delete();
        return redirect()->route('admin.portfolios.index')
                         ->with('success', 'Portfolio berhasil dihapus!');
    }
}
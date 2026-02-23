<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; // HARUS YANG INI
use App\Models\Portfolio;

class PortfolioController extends Controller
{
    public function index(Request $request) // Tambahkan parameter Request
    {
        $query = Portfolio::query();

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        } else {
            $query->where('is_featured', true);
        }

        $portfolios = $query->orderBy('order')
                            ->orderByDesc('created_at')
                            ->paginate(20); 

        $categories = Portfolio::whereNotNull('category')
                                ->distinct()
                                ->pluck('category');

        return view('portfolios.index', compact('portfolios', 'categories'));
    }

    public function show(Portfolio $portfolio)
    {
        // Ambil portfolio lain sebagai "related"
        $related = Portfolio::where('is_featured', true)
                    ->where('id', '!=', $portfolio->id)
                    ->orderBy('order')
                    ->take(3)
                    ->get();

        return view('portfolios.show', compact('portfolio', 'related'));
    }
}
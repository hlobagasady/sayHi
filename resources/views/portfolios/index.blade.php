@extends('layouts.app')
@section('title', 'Portfolio — Bagas Ariefia Pribady')

@push('styles')
    @vite(['resources/css/portfolio.css'])
@endpush

@section('content')

<div class="page-header">
    <div class="section-label">Work</div>
    <h1 class="page-title">Proyek & <em>Portfolio.</em></h1>
    <p class="page-desc">Kumpulan proyek yang pernah saya kerjakan — dari aplikasi web, API, hingga produk yang sudah live.</p>
</div>

{{-- FILTER --}}
@if($categories->count() > 0)
<div class="filter-bar">
    <span class="filter-label">Filter:</span>
    <a href="{{ route('portfolios.index') }}" class="filter-btn {{ !request('category') ? 'active' : '' }}">Semua</a>
    @foreach($categories as $cat)
        <a href="{{ route('portfolios.index', ['category' => $cat]) }}"
           class="filter-btn {{ request('category') == $cat ? 'active' : '' }}">{{ $cat }}</a>
    @endforeach
</div>
@endif

<div class="portfolios-wrapper">
    @if($portfolios->count() > 0)
        
        {{-- 1. TAMPILKAN FEATURED (Hanya di halaman pertama & jika tidak sedang memfilter kategori) --}}
        @if(!request('category') && $portfolios->onFirstPage())
            @php $featured = $portfolios->first(); @endphp
            <a href="{{ route('portfolios.show', $featured) }}" class="portfolio-featured">
                <div style="overflow:hidden">
                    @if($featured->image)
                        <img src="{{ Storage::url($featured->image) }}" class="portfolio-featured-img" alt="{{ $featured->title }}">
                    @else
                        <div class="portfolio-featured-img-placeholder">◈</div>
                    @endif
                </div>
                <div class="portfolio-featured-body">
                    <div class="featured-badge">✦ Featured Project</div>
                    @if($featured->tech_stack_array)
                    <div class="portfolio-tags">
                        @foreach(array_slice($featured->tech_stack_array, 0, 4) as $tech)
                            <span class="portfolio-tag">{{ $tech }}</span>
                        @endforeach
                    </div>
                    @endif
                    <h2 class="portfolio-title-featured">{{ $featured->title }}</h2>
                    <p class="portfolio-excerpt">{{ Str::limit($featured->description, 160) }}</p>
                    <div class="portfolio-meta">
                        @if($featured->category)
                            <span>{{ $featured->category }}</span>
                            <div class="portfolio-meta-dot"></div>
                        @endif
                        <span>{{ count($featured->tech_stack_array) }} teknologi</span>
                    </div>
                    <span class="read-more">Lihat detail →</span>
                </div>
            </a>
            {{-- Ambil sisa data selain yang pertama untuk grid --}}
            @php $gridItems = $portfolios->slice(1); @endphp
        @else
            {{-- Jika sedang filter atau di halaman 2+, semua data masuk grid --}}
            @php $gridItems = $portfolios; @endphp
        @endif

        {{-- 2. TAMPILKAN GRID --}}
        @if($gridItems->count() > 0)
            <div class="portfolios-grid">
                @foreach($gridItems as $portfolio)
                <a href="{{ route('portfolios.show', $portfolio) }}" class="portfolio-card">
                    <div class="portfolio-img-wrap">
                        @if($portfolio->image)
                            <img src="{{ Storage::url($portfolio->image) }}" class="portfolio-img" alt="{{ $portfolio->title }}">
                        @else
                            <div class="portfolio-img-placeholder">◈</div>
                        @endif
                        <div class="card-overlay">
                            <span class="card-overlay-text">Lihat Detail →</span>
                        </div>
                    </div>
                    <div class="portfolio-body">
                        @if($portfolio->category)
                            <div class="portfolio-category">{{ $portfolio->category }}</div>
                        @endif
                        <h3 class="portfolio-title">{{ $portfolio->title }}</h3>
                        <p class="portfolio-desc-sm">{{ Str::limit($portfolio->description, 90) }}</p>
                        @if($portfolio->tech_stack_array)
                        <div class="portfolio-tags" style="margin-bottom: 0;">
                            @foreach(array_slice($portfolio->tech_stack_array, 0, 3) as $tech)
                                <span class="portfolio-tag">{{ $tech }}</span>
                            @endforeach
                            @if(count($portfolio->tech_stack_array) > 3)
                                <span style="font-size:11px; color:var(--text-muted);">+{{ count($portfolio->tech_stack_array) - 3 }}</span>
                            @endif
                        </div>
                        @endif
                    </div>
                </a>
                @endforeach
            </div>
        @endif

    @else
        {{-- 3. EMPTY STATE --}}
        <div class="empty-state">
            <div class="empty-icon">◈</div>
            <h3 class="empty-title">Belum ada portfolio.</h3>
            <p class="empty-desc">Nantikan proyek-proyek saya!</p>
        </div>
    @endif
</div>

@endsection
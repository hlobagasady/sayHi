@extends('layouts.app')
@section('title', 'Blog & Artikel — Nama Kamu')

@push('styles')
<style>
    .page-header { position: relative; z-index: 1; padding: 140px 48px 60px; max-width: 1200px; margin: 0 auto; border-bottom: 1px solid var(--border); animation: fadeUp 0.8s cubic-bezier(0.16,1,0.3,1) both; }
    .page-title { font-family: var(--font-display); font-size: clamp(40px, 6vw, 72px); font-weight: 400; line-height: 1.1; margin-bottom: 16px; }
    .page-title em { font-style: italic; color: var(--accent-light); }
    .page-desc { font-size: 13px; color: var(--text-muted); letter-spacing: 0.03em; line-height: 1.7; max-width: 480px; }
    .filter-bar { position: relative; z-index: 1; max-width: 1200px; margin: 0 auto; padding: 32px 48px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; animation: fadeUp 0.8s 0.1s cubic-bezier(0.16,1,0.3,1) both; }
    .filter-label { font-size: 10px; letter-spacing: 0.15em; text-transform: uppercase; color: var(--text-muted); margin-right: 4px; }
    .filter-btn { padding: 6px 16px; border-radius: 100px; border: 1px solid var(--border); background: transparent; color: var(--text-muted); font-family: var(--font-mono); font-size: 11px; letter-spacing: 0.08em; cursor: pointer; transition: all 0.2s; text-decoration: none; display: inline-block; }
    .filter-btn:hover, .filter-btn.active { border-color: var(--accent); color: var(--accent); background: var(--accent-dim); }
    .posts-wrapper { position: relative; z-index: 1; max-width: 1200px; margin: 0 auto; padding: 0 48px 80px; }
    .post-featured { display: grid; grid-template-columns: 1fr 1fr; background: var(--surface); border: 1px solid var(--border); border-radius: 16px; overflow: hidden; margin-bottom: 24px; text-decoration: none; transition: all 0.3s; animation: fadeUp 0.8s 0.2s cubic-bezier(0.16,1,0.3,1) both; }
    .post-featured:hover { border-color: var(--border-glow); box-shadow: 0 20px 48px rgba(0,0,0,0.5), 0 0 0 1px var(--border-glow); transform: translateY(-4px); }
    .post-featured-img { width: 100%; height: 360px; object-fit: cover; display: block; transition: transform 0.5s; }
    .post-featured:hover .post-featured-img { transform: scale(1.04); }
    .post-featured-img-placeholder { height: 360px; background: var(--surface-2); display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase; }
    .post-featured-body { padding: 48px 40px; display: flex; flex-direction: column; justify-content: center; position: relative; }
    .post-featured-body::before { content: ''; position: absolute; top: 0; bottom: 0; left: 0; width: 1px; background: linear-gradient(transparent, var(--accent), transparent); opacity: 0.3; }
    .featured-badge { display: inline-flex; align-items: center; gap: 6px; font-size: 10px; letter-spacing: 0.15em; text-transform: uppercase; color: var(--accent); background: var(--accent-dim); border: 1px solid var(--border-glow); padding: 4px 12px; border-radius: 100px; margin-bottom: 20px; width: fit-content; }
    .post-category { font-size: 10px; letter-spacing: 0.15em; text-transform: uppercase; color: var(--accent); margin-bottom: 12px; }
    .post-title-featured { font-family: var(--font-display); font-size: 32px; color: var(--text); line-height: 1.2; margin-bottom: 16px; transition: color 0.2s; }
    .post-featured:hover .post-title-featured { color: var(--accent-light); }
    .post-excerpt { font-size: 13px; color: var(--text-muted); line-height: 1.8; letter-spacing: 0.02em; margin-bottom: 28px; }
    .post-meta { display: flex; align-items: center; gap: 16px; font-size: 11px; color: var(--text-muted); }
    .post-meta-dot { width: 3px; height: 3px; background: var(--text-muted); border-radius: 50%; }
    .read-more { display: inline-flex; align-items: center; gap: 8px; font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase; color: var(--accent); margin-top: 20px; transition: gap 0.2s; }
    .post-featured:hover .read-more { gap: 14px; }
    .posts-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .post-card { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; text-decoration: none; display: flex; flex-direction: column; transition: all 0.3s; animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) both; }
    .post-card:nth-child(1){animation-delay:0.25s} .post-card:nth-child(2){animation-delay:0.32s} .post-card:nth-child(3){animation-delay:0.39s} .post-card:nth-child(n+4){animation-delay:0.46s}
    .post-card:hover { border-color: var(--border-glow); transform: translateY(-6px); box-shadow: 0 16px 40px rgba(0,0,0,0.4), 0 0 0 1px var(--border-glow); }
    .post-img-wrap { overflow: hidden; }
    .post-img { width: 100%; height: 180px; object-fit: cover; display: block; transition: transform 0.4s; }
    .post-card:hover .post-img { transform: scale(1.06); }
    .post-img-placeholder { height: 180px; background: var(--surface-2); display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 10px; letter-spacing: 0.1em; text-transform: uppercase; }
    .post-body { padding: 22px; display: flex; flex-direction: column; flex: 1; }
    .post-title { font-family: var(--font-display); font-size: 19px; color: var(--text); margin-bottom: 10px; line-height: 1.3; transition: color 0.2s; flex: 1; }
    .post-card:hover .post-title { color: var(--accent-light); }
    .post-excerpt-sm { font-size: 12px; color: var(--text-muted); line-height: 1.7; letter-spacing: 0.02em; margin-bottom: 18px; }
    .post-footer { display: flex; align-items: center; justify-content: space-between; padding-top: 16px; border-top: 1px solid var(--border); font-size: 11px; color: var(--text-muted); }
    .post-arrow { color: var(--accent); transition: transform 0.2s; }
    .post-card:hover .post-arrow { transform: translateX(4px); }
    .empty-state { text-align: center; padding: 100px 0; }
    .empty-icon { font-size: 48px; margin-bottom: 16px; opacity: 0.3; }
    .empty-title { font-family: var(--font-display); font-size: 24px; color: var(--text-dim); margin-bottom: 8px; }
    .empty-desc { font-size: 12px; color: var(--text-muted); letter-spacing: 0.05em; }
    .pagination-wrap { margin-top: 48px; display: flex; justify-content: center; }
    @media (max-width: 768px) {
        .page-header, .filter-bar, .posts-wrapper { padding-left: 24px; padding-right: 24px; }
        .post-featured { grid-template-columns: 1fr; }
        .post-featured-img, .post-featured-img-placeholder { height: 220px; }
        .post-featured-body { padding: 28px 24px; }
        .posts-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="section-label">Writing</div>
    <h1 class="page-title">Blog & <em>Artikel.</em></h1>
    <p class="page-desc">Kumpulan tulisan soal teknologi, pengalaman, dan hal-hal yang saya pelajari di perjalanan sebagai developer.</p>
</div>

@if($posts->count())
<div class="filter-bar">
    <span class="filter-label">Filter:</span>
    <a href="{{ route('posts.index') }}" class="filter-btn {{ !request('category') ? 'active' : '' }}">Semua</a>
    @foreach($categories as $cat)
        <a href="{{ route('posts.index', ['category' => $cat]) }}"
           class="filter-btn {{ request('category') == $cat ? 'active' : '' }}">{{ $cat }}</a>
    @endforeach
</div>
@endif

<div class="posts-wrapper">
    @forelse($posts as $index => $post)

        @if($index === 0 && !request('category'))
        <a href="{{ route('posts.show', $post->slug) }}" class="post-featured">
            <div style="overflow:hidden">
                @if($post->image)
                    <img src="{{ Storage::url($post->image) }}" class="post-featured-img" alt="{{ $post->title }}">
                @else
                    <div class="post-featured-img-placeholder">No Image</div>
                @endif
            </div>
            <div class="post-featured-body">
                <div class="featured-badge">✦ Featured</div>
                @if($post->category)<div class="post-category">{{ $post->category }}</div>@endif
                <h2 class="post-title-featured">{{ $post->title }}</h2>
                @if($post->excerpt)<p class="post-excerpt">{{ Str::limit($post->excerpt, 140) }}</p>@endif
                <div class="post-meta">
                    <span>{{ $post->published_at->format('d M Y') }}</span>
                    @if($post->category)<div class="post-meta-dot"></div><span>{{ $post->category }}</span>@endif
                </div>
                <span class="read-more">Baca selengkapnya →</span>
            </div>
        </a>
        @endif

        @if($index === 1 && !request('category'))
        <div class="posts-grid">
        @elseif($index === 0 && request('category'))
        <div class="posts-grid">
        @endif

        @if($index > 0 || request('category'))
        <a href="{{ route('posts.show', $post->slug) }}" class="post-card">
            <div class="post-img-wrap">
                @if($post->image)
                    <img src="{{ Storage::url($post->image) }}" class="post-img" alt="{{ $post->title }}">
                @else
                    <div class="post-img-placeholder">No Image</div>
                @endif
            </div>
            <div class="post-body">
                @if($post->category)<div class="post-category" style="margin-bottom:10px">{{ $post->category }}</div>@endif
                <h3 class="post-title">{{ $post->title }}</h3>
                @if($post->excerpt)<p class="post-excerpt-sm">{{ Str::limit($post->excerpt, 90) }}</p>@endif
                <div class="post-footer">
                    <span>{{ $post->published_at->format('d M Y') }}</span>
                    <span class="post-arrow">→</span>
                </div>
            </div>
        </a>
        @endif

        @if($loop->last && ($index > 0 || request('category')))
        </div>
        @endif

    @empty
    <div class="empty-state">
        <div class="empty-icon">✦</div>
        <h3 class="empty-title">Belum ada artikel.</h3>
        <p class="empty-desc">Nantikan tulisan pertama saya!</p>
    </div>
    @endforelse

    @if($posts->hasPages())
    <div class="pagination-wrap">{{ $posts->links() }}</div>
    @endif
</div>

@endsection
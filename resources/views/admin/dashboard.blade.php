@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

{{-- STATS --}}
<div class="stats-grid">
    <div class="stat-card anim-1">
        <div class="stat-header">
            <span class="stat-icon">✍</span>
            <span class="stat-trend up">↑ Aktif</span>
        </div>
        <div class="stat-value">{{ \App\Models\Post::count() }}</div>
        <div class="stat-label">Total Artikel</div>
    </div>
    <div class="stat-card anim-2">
        <div class="stat-header">
            <span class="stat-icon">🌐</span>
            <span class="stat-trend up">↑ Live</span>
        </div>
        <div class="stat-value">{{ \App\Models\Post::where('is_published', true)->count() }}</div>
        <div class="stat-label">Published</div>
    </div>
    <div class="stat-card anim-3">
        <div class="stat-header">
            <span class="stat-icon">📝</span>
            <span class="stat-trend neutral">● Draft</span>
        </div>
        <div class="stat-value">{{ \App\Models\Post::where('is_published', false)->count() }}</div>
        <div class="stat-label">Draft</div>
    </div>
    <div class="stat-card anim-4">
        <div class="stat-header">
            <span class="stat-icon">📅</span>
            <span class="stat-trend up">↑ Baru</span>
        </div>
        <div class="stat-value">{{ \App\Models\Post::whereMonth('created_at', now()->month)->count() }}</div>
        <div class="stat-label">Artikel Bulan Ini</div>
    </div>
</div>

{{-- RECENT POSTS --}}
<div class="table-wrap anim-2">
    <div class="table-header">
        <span class="table-title">Artikel Terbaru</span>
        <a href="{{ route('admin.posts.create') }}" class="topbar-btn topbar-btn-primary">
            + Tulis Artikel
        </a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse(\App\Models\Post::latest()->take(5)->get() as $post)
            <tr>
                <td class="td-title">{{ Str::limit($post->title, 45) }}</td>
                <td class="td-muted">{{ $post->category ?? '—' }}</td>
                <td>
                    @if($post->is_published)
                        <span class="badge badge-success">Published</span>
                    @else
                        <span class="badge badge-warning">Draft</span>
                    @endif
                </td>
                <td class="td-muted">{{ $post->created_at->format('d M Y') }}</td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('admin.posts.edit', $post) }}" class="action-btn">Edit</a>
                        <a href="{{ route('posts.show', $post->slug) }}" class="action-btn" target="_blank">↗</a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding: 48px; color: var(--text-muted); font-size: 13px;">
                    Belum ada artikel. <a href="{{ route('admin.posts.create') }}" style="color: var(--accent);">Tulis sekarang →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
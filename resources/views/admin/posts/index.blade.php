@extends('layouts.admin')
@section('title', 'Blog & Artikel')
@section('breadcrumb', 'Blog & Artikel')

@section('topbar-actions')
    <a href="{{ route('admin.posts.create') }}" class="topbar-btn topbar-btn-primary">
        + Tulis Artikel
    </a>
@endsection

@section('content')

<div class="table-wrap anim-1">
    <div class="table-header">
        <span class="table-title">{{ $posts->total() }} artikel ditemukan</span>
    </div>
    <table>
        <thead>
            <tr>
                <th style="width: 40%">Judul</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
            <tr>
                <td>
                    <div class="td-title">{{ Str::limit($post->title, 50) }}</div>
                    @if($post->excerpt)
                    <div class="td-muted" style="margin-top: 3px;">{{ Str::limit($post->excerpt, 60) }}</div>
                    @endif
                </td>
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
                        <a href="{{ route('admin.posts.edit', $post) }}" class="action-btn">✎ Edit</a>
                        @if($post->is_published)
                        <a href="{{ route('posts.show', $post->slug) }}" class="action-btn" target="_blank">↗</a>
                        @endif
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}"
                              onsubmit="return confirm('Hapus artikel ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-btn action-btn-danger">✕</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding: 60px; color: var(--text-muted); font-size: 13px;">
                    Belum ada artikel.<br>
                    <a href="{{ route('admin.posts.create') }}" style="color: var(--accent); margin-top: 8px; display: inline-block;">Tulis artikel pertama →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($posts->hasPages())
    <div class="pagination-wrap">
        <span class="pagination-info">
            Menampilkan {{ $posts->firstItem() }}–{{ $posts->lastItem() }} dari {{ $posts->total() }}
        </span>
        <div class="pagination-links">
            {{ $posts->links() }}
        </div>
    </div>
    @endif
</div>

@endsection
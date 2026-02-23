@extends('layouts.admin')
@section('title', 'Portfolio')
@section('breadcrumb', 'Portfolio')

@section('topbar-actions')
    <a href="{{ route('admin.portfolios.create') }}" class="topbar-btn topbar-btn-primary">
        + Tambah Portfolio
    </a>
@endsection

@section('content')

<div class="table-wrap anim-1">
    <div class="table-header">
        <span class="table-title">{{ $portfolios->total() }} portfolio ditemukan</span>
    </div>
    <table>
        <thead>
            <tr>
                <th style="width:60px">Cover</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Tech Stack</th>
                <th>Featured</th>
                <th>Order</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($portfolios as $portfolio)
            <tr>
                <td>
                    @if($portfolio->image)
                        <img src="{{ Storage::url($portfolio->image) }}"
                             style="width:48px; height:36px; object-fit:cover; border-radius:6px; border:1px solid var(--border);">
                    @else
                        <div style="width:48px; height:36px; border-radius:6px; background:var(--surface-2); border:1px solid var(--border); display:flex; align-items:center; justify-content:center; font-size:16px;">◈</div>
                    @endif
                </td>
                <td>
                    <div class="td-title">{{ Str::limit($portfolio->title, 40) }}</div>
                    <div class="td-muted" style="margin-top:3px;">{{ Str::limit($portfolio->description, 55) }}</div>
                </td>
                <td class="td-muted">{{ $portfolio->category ?? '—' }}</td>
                <td>
                    @if($portfolio->tech_stack)
                    <div style="display:flex; gap:4px; flex-wrap:wrap;">
                        @foreach(array_slice($portfolio->tech_stack_array, 0, 3) as $tech)
                        <span style="font-size:10px; padding:2px 8px; border-radius:100px; background:var(--accent-dim); color:var(--accent); border:1px solid var(--border-glow); letter-spacing:0.05em;">{{ $tech }}</span>
                        @endforeach
                        @if(count($portfolio->tech_stack_array) > 3)
                        <span class="td-muted" style="font-size:11px;">+{{ count($portfolio->tech_stack_array) - 3 }}</span>
                        @endif
                    </div>
                    @else
                    <span class="td-muted">—</span>
                    @endif
                </td>
                <td>
                    @if($portfolio->is_featured)
                        <span class="badge badge-success">Featured</span>
                    @else
                        <span class="badge badge-warning">Hidden</span>
                    @endif
                </td>
                <td class="td-muted">{{ $portfolio->order }}</td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="action-btn">✎ Edit</a>
                        <form method="POST" action="{{ route('admin.portfolios.destroy', $portfolio) }}"
                              onsubmit="return confirm('Hapus portfolio ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-btn action-btn-danger">✕</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; padding:60px; color:var(--text-muted); font-size:13px;">
                    Belum ada portfolio.<br>
                    <a href="{{ route('admin.portfolios.create') }}" style="color:var(--accent); margin-top:8px; display:inline-block;">Tambah portfolio pertama →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($portfolios->hasPages())
    <div class="pagination-wrap">
        <span class="pagination-info">
            Menampilkan {{ $portfolios->firstItem() }}–{{ $portfolios->lastItem() }} dari {{ $portfolios->total() }}
        </span>
        <div>{{ $portfolios->links() }}</div>
    </div>
    @endif
</div>

@endsection
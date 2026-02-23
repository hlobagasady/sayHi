@extends('layouts.admin')
@section('title', 'Edit Artikel')
@section('breadcrumb', 'Edit Artikel')

@section('topbar-actions')
    @if($post->is_published)
    <a href="{{ route('posts.show', $post->slug) }}" class="topbar-btn topbar-btn-ghost" target="_blank">↗ Lihat</a>
    @endif
    <a href="{{ route('admin.posts.index') }}" class="topbar-btn topbar-btn-ghost">← Kembali</a>
@endsection

@section('content')

<form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="form-card anim-1">
        <div class="form-card-header">
            <div class="form-card-icon">✎</div>
            <div>
                <div class="form-card-title">Edit Artikel</div>
                <div class="form-card-sub">{{ Str::limit($post->title, 50) }}</div>
            </div>
        </div>

        <div class="form-body">
            <div class="form-grid">

                {{-- Judul --}}
                <div class="form-group form-grid-full">
                    <label class="form-label">Judul Artikel *</label>
                    <input type="text" name="title" class="form-input"
                           value="{{ old('title', $post->title) }}" placeholder="Masukkan judul artikel...">
                    @error('title') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Kategori --}}
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-input"
                           value="{{ old('category', $post->category) }}" placeholder="Laravel, Tips, Tutorial...">
                </div>

                {{-- Status --}}
                <div class="form-group" style="justify-content: flex-end; padding-top: 8px;">
                    <label class="form-label">Status Publikasi</label>
                    <div class="toggle-wrap" style="margin-top: 4px;">
                        <input type="checkbox" name="is_published" id="is_published"
                               class="toggle-input" value="1"
                               {{ old('is_published', $post->is_published) ? 'checked' : '' }}>
                        <label for="is_published" class="toggle"></label>
                        <span class="toggle-label" id="toggle-status">
                            {{ $post->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </div>
                </div>

                {{-- Excerpt --}}
                <div class="form-group form-grid-full">
                    <label class="form-label">Excerpt / Ringkasan</label>
                    <textarea name="excerpt" class="form-textarea" style="min-height: 80px;"
                              placeholder="Ringkasan singkat artikel...">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>

                {{-- Konten --}}
                <div class="form-group form-grid-full">
                    <label class="form-label">Konten Artikel *</label>
                    <textarea name="content" class="form-textarea" style="min-height: 320px;"
                              placeholder="Tulis konten artikel di sini...">{{ old('content', $post->content) }}</textarea>
                    @error('content') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Gambar --}}
                <div class="form-group form-grid-full">
                    <label class="form-label">Gambar Cover</label>

                    {{-- Preview gambar existing --}}
                    @if($post->image)
                    <div style="margin-bottom: 12px;">
                        <img src="{{ Storage::url($post->image) }}" class="img-preview" style="display:block;">
                        <span class="form-hint" style="display:block; margin-top:6px;">Gambar saat ini. Upload baru untuk mengganti.</span>
                    </div>
                    @endif

                    <label class="file-input-label" for="image">
                        <span>📷</span>
                        <span id="file-label">{{ $post->image ? 'Ganti gambar cover...' : 'Pilih gambar cover...' }} (maks. 10MB)</span>
                    </label>
                    <input type="file" name="image" id="image" class="file-input"
                           accept="image/*" onchange="previewImage(event)">
                    <img id="image-preview" class="img-preview" style="display:none; margin-top: 10px;">
                    @error('image') <span class="form-error">{{ $message }}</span> @enderror
                </div>

            </div>
        </div>

    <div class="form-footer">
            <button type="submit" class="btn-submit">✓ Update Artikel</button>
            <a href="{{ route('admin.posts.index') }}" class="btn-cancel">Batal</a>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const preview = document.getElementById('image-preview');
            const label = document.getElementById('file-label');
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
            label.textContent = file.name;
        }
    }

    // Update toggle label
    document.getElementById('is_published').addEventListener('change', function() {
        document.getElementById('toggle-status').textContent = this.checked ? 'Published' : 'Draft';
    });
</script>
@endpush
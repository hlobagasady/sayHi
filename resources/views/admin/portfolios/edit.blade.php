@extends('layouts.admin')
@section('title', 'Edit Portfolio')
@section('breadcrumb', 'Edit Portfolio')

@section('topbar-actions')
    @if($portfolio->url)
    <a href="{{ $portfolio->url }}" class="topbar-btn topbar-btn-ghost" target="_blank">↗ Live Demo</a>
    @endif
    <a href="{{ route('admin.portfolios.index') }}" class="topbar-btn topbar-btn-ghost">← Kembali</a>
@endsection

@section('content')

<form method="POST" action="{{ route('admin.portfolios.update', $portfolio) }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="form-card anim-1">
        <div class="form-card-header">
            <div class="form-card-icon">✎</div>
            <div>
                <div class="form-card-title">Edit Portfolio</div>
                <div class="form-card-sub">{{ Str::limit($portfolio->title, 50) }}</div>
            </div>
        </div>

        <div class="form-body">
            <div class="form-grid">

                <div class="form-group form-grid-full">
                    <label class="form-label">Nama Proyek *</label>
                    <input type="text" name="title" class="form-input"
                           value="{{ old('title', $portfolio->title) }}" placeholder="Nama proyek...">
                    @error('title') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-input"
                           value="{{ old('category', $portfolio->category) }}" placeholder="Web App, Mobile, API...">
                </div>

                <div class="form-group">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="order" class="form-input"
                           value="{{ old('order', $portfolio->order) }}" min="0">
                    <span class="form-hint">Angka kecil tampil lebih dulu.</span>
                </div>

                <div class="form-group form-grid-full">
                    <label class="form-label">Deskripsi Proyek *</label>
                    <textarea name="description" class="form-textarea" style="min-height:120px;"
                              placeholder="Deskripsi proyek...">{{ old('description', $portfolio->description) }}</textarea>
                    @error('description') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group form-grid-full">
                    <label class="form-label">Tech Stack</label>
                    <input type="text" name="tech_stack" class="form-input"
                           value="{{ old('tech_stack', $portfolio->tech_stack) }}"
                           placeholder="Laravel, Vue.js, PostgreSQL, Tailwind CSS">
                    <span class="form-hint">Pisahkan dengan koma.</span>
                </div>

                <div class="form-group">
                    <label class="form-label">URL Live Demo</label>
                    <input type="url" name="url" class="form-input"
                           value="{{ old('url', $portfolio->url) }}" placeholder="https://project.com">
                    @error('url') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">URL GitHub</label>
                    <input type="url" name="github_url" class="form-input"
                           value="{{ old('github_url', $portfolio->github_url) }}"
                           placeholder="https://github.com/username/repo">
                    @error('github_url') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group form-grid-full">
                    <label class="form-label">Screenshot / Cover Proyek</label>
                    @if($portfolio->image)
                    <div style="margin-bottom:12px;">
                        <img src="{{ Storage::url($portfolio->image) }}" class="img-preview" style="display:block;">
                        <span class="form-hint" style="display:block; margin-top:6px;">Gambar saat ini. Upload baru untuk mengganti.</span>
                    </div>
                    @endif
                    <label class="file-input-label" for="image">
                        <span>🖼</span>
                        <span id="file-label">{{ $portfolio->image ? 'Ganti gambar...' : 'Pilih gambar...' }} (maks. 10MB)</span>
                    </label>
                    <input type="file" name="image" id="image" class="file-input"
                           accept="image/*" onchange="previewImage(event)">
                    <img id="image-preview" class="img-preview" style="display:none; margin-top:10px;">
                    @error('image') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group form-grid-full">
                    <label class="form-label">Visibilitas</label>
                    <div class="toggle-wrap">
                        <input type="checkbox" name="is_featured" id="is_featured"
                               class="toggle-input" value="1"
                               {{ old('is_featured', $portfolio->is_featured) ? 'checked' : '' }}>
                        <label for="is_featured" class="toggle"></label>
                        <span class="toggle-label">Tampilkan di halaman portfolio</span>
                    </div>
                </div>

            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn-submit">✓ Update Portfolio</button>
            <a href="{{ route('admin.portfolios.index') }}" class="btn-cancel">Batal</a>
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
            document.getElementById('file-label').textContent = file.name;
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    }
</script>
@endpush
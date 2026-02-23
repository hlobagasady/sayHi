@extends('layouts.admin')
@section('title', 'Tulis Artikel')
@section('breadcrumb', 'Tulis Artikel')

@section('topbar-actions')
    <a href="{{ route('admin.posts.index') }}" class="topbar-btn topbar-btn-ghost">← Kembali</a>
@endsection

@section('content')

<form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="form-card anim-1">
        <div class="form-card-header">
            <div class="form-card-icon">✍</div>
            <div>
                <div class="form-card-title">Artikel Baru</div>
                <div class="form-card-sub">Isi semua field yang diperlukan</div>
            </div>
        </div>

        <div class="form-body">
            <div class="form-grid">

                {{-- Judul --}}
                <div class="form-group form-grid-full">
                    <label class="form-label">Judul Artikel *</label>
                    <input type="text" name="title" class="form-input"
                           value="{{ old('title') }}" placeholder="Masukkan judul artikel...">
                    @error('title') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Kategori --}}
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-input"
                           value="{{ old('category') }}" placeholder="Laravel, Tips, Tutorial...">
                </div>

                {{-- Status --}}
                <div class="form-group" style="justify-content: flex-end; padding-top: 8px;">
                    <label class="form-label">Status Publikasi</label>
                    <div class="toggle-wrap" style="margin-top: 4px;">
                        <input type="checkbox" name="is_published" id="is_published"
                               class="toggle-input" value="1"
                               {{ old('is_published') ? 'checked' : '' }}>
                        <label for="is_published" class="toggle"></label>
                        <span class="toggle-label">Publish sekarang</span>
                    </div>
                </div>

                {{-- Excerpt --}}
                <div class="form-group form-grid-full">
                    <label class="form-label">Excerpt / Ringkasan</label>
                    <textarea name="excerpt" class="form-textarea" style="min-height: 80px;"
                              placeholder="Ringkasan singkat artikel yang muncul di halaman blog...">{{ old('excerpt') }}</textarea>
                    <span class="form-hint">Maks. 200 karakter. Ditampilkan di halaman blog sebagai preview.</span>
                </div>

                {{-- Konten --}}
                <div class="form-group form-grid-full">
                    <label class="form-label">Konten Artikel *</label>
                    <textarea name="content" class="form-textarea" style="min-height: 320px;"
                              placeholder="Tulis konten artikel di sini...">{{ old('content') }}</textarea>
                    @error('content') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Gambar --}}
                <div class="form-group form-grid-full">
                    <label class="form-label">Gambar Cover</label>
                    <label class="file-input-label" for="image">
                        <span>📷</span>
                        <span id="file-label">Pilih gambar cover... (maks. 10MB)</span>
                    </label>
                    <input type="file" name="image" id="image" class="file-input"
                           accept="image/*" onchange="previewImage(event)">
                    <img id="image-preview" class="img-preview" style="display:none;">
                    <span class="form-hint">Format: JPG, PNG, WebP. Disarankan rasio 16:9.</span>
                    @error('image') <span class="form-error">{{ $message }}</span> @enderror
                </div>

            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn-submit">✓ Simpan Artikel</button>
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
</script>
@endpush
@extends('layouts.admin')
@section('title', 'Tambah Portfolio')
@section('breadcrumb', 'Tambah Portfolio')

@section('topbar-actions')
    <a href="{{ route('admin.portfolios.index') }}" class="topbar-btn topbar-btn-ghost">← Kembali</a>
@endsection

@section('content')

<form method="POST" action="{{ route('admin.portfolios.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="form-card anim-1">
        <div class="form-card-header">
            <div class="form-card-icon">◈</div>
            <div>
                <div class="form-card-title">Portfolio Baru</div>
                <div class="form-card-sub">Tambahkan proyek ke halaman portfolio kamu</div>
            </div>
        </div>

        <div class="form-body">
            <div class="form-grid">

                {{-- Judul --}}
                <div class="form-group form-grid-full">
                    <label class="form-label">Nama Proyek *</label>
                    <input type="text" name="title" class="form-input"
                           value="{{ old('title') }}" placeholder="Contoh: E-Commerce Platform">
                    @error('title') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Kategori & Order --}}
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-input"
                           value="{{ old('category') }}" placeholder="Web App, Mobile, API...">
                </div>

                <div class="form-group">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="order" class="form-input"
                           value="{{ old('order', 0) }}" placeholder="0" min="0">
                    <span class="form-hint">Angka kecil tampil lebih dulu.</span>
                </div>

                {{-- Deskripsi --}}
                <div class="form-group form-grid-full">
                    <label class="form-label">Deskripsi Proyek *</label>
                    <textarea name="description" class="form-textarea" style="min-height:120px;"
                              placeholder="Jelaskan proyek ini secara singkat — fitur utama, tujuan, dan dampaknya...">{{ old('description') }}</textarea>
                    @error('description') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Tech Stack --}}
                <div class="form-group form-grid-full">
                    <label class="form-label">Tech Stack</label>
                    <input type="text" name="tech_stack" class="form-input"
                           value="{{ old('tech_stack') }}" placeholder="Laravel, Vue.js, PostgreSQL, Tailwind CSS">
                    <span class="form-hint">Pisahkan dengan koma. Contoh: Laravel, Vue.js, MySQL</span>
                </div>

                {{-- URL --}}
                <div class="form-group">
                    <label class="form-label">URL Live Demo</label>
                    <input type="url" name="url" class="form-input"
                           value="{{ old('url') }}" placeholder="https://project.com">
                    @error('url') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- GitHub --}}
                <div class="form-group">
                    <label class="form-label">URL GitHub</label>
                    <input type="url" name="github_url" class="form-input"
                           value="{{ old('github_url') }}" placeholder="https://github.com/username/repo">
                    @error('github_url') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Gambar --}}
                <div class="form-group form-grid-full">
                    <label class="form-label">Screenshot / Cover Proyek</label>
                    <label class="file-input-label" for="image">
                        <span>🖼</span>
                        <span id="file-label">Pilih screenshot proyek... (maks. 10MB)</span>
                    </label>
                    <input type="file" name="image" id="image" class="file-input"
                           accept="image/*" onchange="previewImage(event)">
                    <img id="image-preview" class="img-preview" style="display:none; margin-top:10px;">
                    <span class="form-hint">Format: JPG, PNG, WebP. Disarankan rasio 16:9.</span>
                    @error('image') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Featured --}}
                <div class="form-group form-grid-full">
                    <label class="form-label">Visibilitas</label>
                    <div class="toggle-wrap">
                        <input type="checkbox" name="is_featured" id="is_featured"
                               class="toggle-input" value="1"
                               {{ old('is_featured', true) ? 'checked' : '' }}>
                        <label for="is_featured" class="toggle"></label>
                        <span class="toggle-label">Tampilkan di halaman portfolio</span>
                    </div>
                </div>

            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn-submit">✓ Simpan Portfolio</button>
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
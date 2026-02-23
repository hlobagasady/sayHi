@extends('layouts.app')
@section('title', $post->title . ' — Nama Kamu')

@push('styles')
<style>
    .reading-progress { position: fixed; top: 0; left: 0; height: 2px; z-index: 200; background: linear-gradient(90deg, var(--accent), var(--accent-light)); width: 0%; transition: width 0.1s; }
    .article-wrap { position: relative; z-index: 1; max-width: 760px; margin: 0 auto; padding: 120px 24px 80px; }
    .back-link { display: inline-flex; align-items: center; gap: 8px; font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text-muted); text-decoration: none; transition: all 0.2s; margin-bottom: 48px; animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) both; }
    .back-link:hover { color: var(--accent); gap: 12px; }
    .back-arrow { transition: transform 0.2s; }
    .back-link:hover .back-arrow { transform: translateX(-4px); }
    .article-header { margin-bottom: 48px; padding-bottom: 40px; border-bottom: 1px solid var(--border); animation: fadeUp 0.6s 0.1s cubic-bezier(0.16,1,0.3,1) both; }
    .article-category { display: inline-flex; align-items: center; gap: 8px; font-size: 10px; letter-spacing: 0.18em; text-transform: uppercase; color: var(--accent); background: var(--accent-dim); border: 1px solid var(--border-glow); padding: 4px 14px; border-radius: 100px; margin-bottom: 24px; }
    .article-title { font-family: var(--font-display); font-size: clamp(32px, 5vw, 52px); font-weight: 400; line-height: 1.15; color: var(--text); margin-bottom: 20px; }
    .article-title em { font-style: italic; color: var(--accent-light); }
    .article-excerpt { font-size: 15px; line-height: 1.8; color: var(--text-dim); letter-spacing: 0.02em; margin-bottom: 28px; }
    .article-meta { display: flex; align-items: center; gap: 20px; font-size: 11px; color: var(--text-muted); letter-spacing: 0.05em; }
    .meta-dot { width: 3px; height: 3px; background: var(--border-glow); border-radius: 50%; }
    .article-cover { width: 100%; max-height: 460px; object-fit: cover; border-radius: 12px; display: block; border: 1px solid var(--border); margin-bottom: 48px; animation: fadeUp 0.6s 0.15s cubic-bezier(0.16,1,0.3,1) both; }
    .article-content { animation: fadeUp 0.6s 0.2s cubic-bezier(0.16,1,0.3,1) both; font-size: 15px; line-height: 1.9; color: var(--text-dim); letter-spacing: 0.02em; }
    .article-content p { margin-bottom: 24px; }
    .article-content h2 { font-family: var(--font-display); font-size: 28px; font-weight: 400; color: var(--text); margin: 48px 0 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border); }
    .article-content h3 { font-family: var(--font-display); font-size: 22px; font-weight: 400; color: var(--text-dim); margin: 36px 0 16px; }
    .article-content strong { color: var(--text); font-weight: 500; }
    .article-content a { color: var(--accent); text-decoration: none; border-bottom: 1px solid var(--border-glow); transition: border-color 0.2s, color 0.2s; }
    .article-content a:hover { color: var(--accent-light); border-color: var(--accent-light); }
    .article-content code { background: var(--surface); border: 1px solid var(--border); padding: 2px 8px; border-radius: 4px; font-family: var(--font-mono); font-size: 13px; color: var(--accent-light); }
    .article-content pre { background: var(--surface); border: 1px solid var(--border); border-radius: 10px; padding: 24px; overflow-x: auto; margin: 28px 0; position: relative; }
    .article-content pre::before { content: ''; position: absolute; top: 0; left: 20%; right: 20%; height: 1px; background: linear-gradient(90deg, transparent, var(--accent), transparent); }
    .article-content pre code { background: transparent; border: none; padding: 0; font-size: 13px; line-height: 1.7; color: var(--text-dim); }
    .article-content blockquote { border-left: 2px solid var(--accent); padding: 16px 24px; margin: 32px 0; background: var(--surface); border-radius: 0 8px 8px 0; font-style: italic; color: var(--text-dim); }
    .article-content ul, .article-content ol { padding-left: 24px; margin-bottom: 24px; }
    .article-content li { margin-bottom: 8px; }
    .article-content ul li::marker { color: var(--accent); }
    .article-footer { margin-top: 64px; padding-top: 40px; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; animation: fadeUp 0.6s 0.3s cubic-bezier(0.16,1,0.3,1) both; }
    .tag-list { display: flex; gap: 8px; flex-wrap: wrap; }
    .tag { padding: 4px 14px; border-radius: 100px; border: 1px solid var(--border); font-size: 11px; letter-spacing: 0.08em; color: var(--text-muted); text-transform: uppercase; transition: all 0.2s; }
    .tag:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-dim); }
    .share-btn { display: inline-flex; align-items: center; gap: 8px; padding: 8px 20px; border-radius: 8px; border: 1px solid var(--border); background: transparent; color: var(--text-muted); font-family: var(--font-mono); font-size: 11px; letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer; transition: all 0.2s; }
    .share-btn:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-dim); }
    .article-cta { margin-top: 60px; background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 40px; text-align: center; position: relative; overflow: hidden; animation: fadeUp 0.6s 0.35s cubic-bezier(0.16,1,0.3,1) both; }
    .article-cta::before { content: ''; position: absolute; top: 0; left: 20%; right: 20%; height: 1px; background: linear-gradient(90deg, transparent, var(--accent), transparent); }
    .cta-title { font-family: var(--font-display); font-size: 24px; margin-bottom: 12px; }
    .cta-title em { font-style: italic; color: var(--accent-light); }
    .cta-desc { font-size: 12px; color: var(--text-muted); letter-spacing: 0.03em; line-height: 1.7; margin-bottom: 24px; }
    .cta-actions { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; }
    @media (max-width: 768px) {
        .article-wrap { padding: 100px 24px 60px; }
        .article-footer { flex-direction: column; gap: 20px; align-items: flex-start; }
    }
</style>
@endpush

@section('content')

<div class="reading-progress" id="readingProgress"></div>

<div class="article-wrap">

    <a href="{{ route('posts.index') }}" class="back-link">
        <span class="back-arrow">←</span>
        <span>Kembali ke Blog</span>
    </a>

    <div class="article-header">
        @if($post->category)
        <div class="article-category">✦ {{ $post->category }}</div>
        @endif
        <h1 class="article-title">{{ $post->title }}</h1>
        @if($post->excerpt)
        <p class="article-excerpt">{{ $post->excerpt }}</p>
        @endif
        <div class="article-meta">
            <span>{{ $post->published_at->format('d F Y') }}</span>
            @if($post->category)
            <div class="meta-dot"></div>
            <span>{{ $post->category }}</span>
            @endif
            <div class="meta-dot"></div>
            <span>{{ ceil(str_word_count(strip_tags($post->content)) / 200) }} menit baca</span>
        </div>
    </div>

    @if($post->image)
    <img src="{{ Storage::url($post->image) }}" class="article-cover" alt="{{ $post->title }}">
    @endif

    <div class="article-content">
        {!! nl2br(e($post->content)) !!}
    </div>

    <div class="article-footer">
        @if($post->category)
        <div class="tag-list">
            <span class="tag">{{ $post->category }}</span>
        </div>
        @endif
        <button class="share-btn" onclick="navigator.clipboard.writeText(window.location.href).then(()=>this.textContent='✓ Copied!')">
            ↗ Share
        </button>
    </div>

    <div class="article-cta">
        <h3 class="cta-title">Mau <em>berdiskusi</em>?</h3>
        <p class="cta-desc">Punya pertanyaan atau pendapat tentang artikel ini? Saya senang mendengarnya.</p>
        <div class="cta-actions">
            <a href="{{ route('home') }}#contact" class="btn-primary">Hubungi Saya →</a>
            <a href="{{ route('posts.index') }}" class="btn-ghost">Artikel Lainnya</a>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    window.addEventListener('scroll', () => {
        const doc = document.documentElement;
        const pct = doc.scrollTop / (doc.scrollHeight - doc.clientHeight) * 100;
        document.getElementById('readingProgress').style.width = pct + '%';
    });
</script>
@endpush
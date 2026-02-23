@extends('layouts.app')
@section('title', $portfolio->title . ' — Portfolio')

@push('styles')
<style>
    .portfolio-wrap { position: relative; z-index: 1; max-width: 1100px; margin: 0 auto; padding: 120px 48px 80px; }

    /* BACK */
    .back-link { display: inline-flex; align-items: center; gap: 8px; font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text-muted); text-decoration: none; transition: all 0.2s; margin-bottom: 48px; animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) both; }
    .back-link:hover { color: var(--accent); gap: 12px; }
    .back-arrow { transition: transform 0.2s; }
    .back-link:hover .back-arrow { transform: translateX(-4px); }

    /* HERO SECTION */
    .portfolio-hero { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: start; margin-bottom: 64px; animation: fadeUp 0.6s 0.1s cubic-bezier(0.16,1,0.3,1) both; }

    .portfolio-hero-left { display: flex; flex-direction: column; }

    .portfolio-category-badge { display: inline-flex; align-items: center; gap: 8px; font-size: 10px; letter-spacing: 0.18em; text-transform: uppercase; color: var(--accent); background: var(--accent-dim); border: 1px solid var(--border-glow); padding: 4px 14px; border-radius: 100px; margin-bottom: 24px; width: fit-content; }

    .portfolio-title { font-family: var(--font-display); font-size: clamp(32px, 5vw, 52px); font-weight: 400; line-height: 1.15; color: var(--text); margin-bottom: 20px; }
    .portfolio-title em { font-style: italic; color: var(--accent-light); }

    .portfolio-desc { font-size: 14px; line-height: 1.9; color: var(--text-dim); letter-spacing: 0.02em; margin-bottom: 32px; }

    /* CTA Buttons */
    .portfolio-cta { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 40px; }
    .cta-btn { display: inline-flex; align-items: center; gap: 8px; padding: 11px 22px; border-radius: 8px; font-family: var(--font-mono); font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase; text-decoration: none; transition: all 0.2s; }
    .cta-btn-primary { background: var(--accent); color: #000; }
    .cta-btn-primary:hover { background: var(--accent-light); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(42,157,143,0.4); }
    .cta-btn-ghost { border: 1px solid var(--border); color: var(--text-dim); }
    .cta-btn-ghost:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-dim); }

    /* Info cards */
    .portfolio-info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .info-card { background: var(--surface); border: 1px solid var(--border); border-radius: 10px; padding: 16px; transition: border-color 0.2s; }
    .info-card:hover { border-color: var(--border-glow); }
    .info-label { font-size: 9px; letter-spacing: 0.18em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 6px; }
    .info-value { font-size: 13px; color: var(--text); }
    .info-value a { color: var(--accent); text-decoration: none; transition: color 0.2s; }
    .info-value a:hover { color: var(--accent-light); }

    /* Hero image */
    .portfolio-hero-right { position: sticky; top: 100px; }
    .portfolio-cover { width: 100%; aspect-ratio: 16/10; object-fit: cover; border-radius: 12px; border: 1px solid var(--border); display: block; transition: border-color 0.3s; }
    .portfolio-cover:hover { border-color: var(--border-glow); }
    .portfolio-cover-placeholder { width: 100%; aspect-ratio: 16/10; background: var(--surface); border: 1px solid var(--border); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 64px; opacity: 0.2; position: relative; overflow: hidden; }
    .portfolio-cover-placeholder::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(45deg, transparent, transparent 15px, rgba(42,157,143,0.03) 15px, rgba(42,157,143,0.03) 30px); }

    /* TECH STACK */
    .tech-section { margin-bottom: 48px; padding-bottom: 48px; border-bottom: 1px solid var(--border); animation: fadeUp 0.6s 0.15s cubic-bezier(0.16,1,0.3,1) both; }
    .tech-section-title { font-size: 10px; letter-spacing: 0.2em; text-transform: uppercase; color: var(--accent); display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
    .tech-section-title::after { content: ''; flex: 1; height: 1px; background: var(--border); }
    .tech-grid { display: flex; gap: 10px; flex-wrap: wrap; }
    .tech-chip { display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 8px; background: var(--surface); border: 1px solid var(--border); font-size: 12px; color: var(--text-dim); letter-spacing: 0.05em; transition: all 0.2s; }
    .tech-chip:hover { border-color: var(--border-glow); color: var(--accent); background: var(--accent-dim); }
    .tech-chip-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--accent); }

    /* RELATED */
    .related-section { margin-top: 64px; animation: fadeUp 0.6s 0.2s cubic-bezier(0.16,1,0.3,1) both; }
    .related-title { font-family: var(--font-display); font-size: 28px; margin-bottom: 28px; }
    .related-title em { font-style: italic; color: var(--accent-light); }
    .related-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }

    .related-card { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; text-decoration: none; display: flex; flex-direction: column; transition: all 0.3s; }
    .related-card:hover { border-color: var(--border-glow); transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,0.4); }
    .related-img { width: 100%; height: 140px; object-fit: cover; display: block; transition: transform 0.4s; }
    .related-card:hover .related-img { transform: scale(1.05); }
    .related-img-placeholder { height: 140px; background: var(--surface-2); display: flex; align-items: center; justify-content: center; font-size: 28px; opacity: 0.2; }
    .related-body { padding: 16px; }
    .related-card-title { font-family: var(--font-display); font-size: 17px; color: var(--text); margin-bottom: 6px; line-height: 1.3; transition: color 0.2s; }
    .related-card:hover .related-card-title { color: var(--accent-light); }
    .related-card-desc { font-size: 12px; color: var(--text-muted); line-height: 1.6; }
    .related-card-footer { padding: 12px 16px; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; font-size: 11px; color: var(--text-muted); }
    .related-arrow { color: var(--accent); transition: transform 0.2s; }
    .related-card:hover .related-arrow { transform: translateX(4px); }

    @media (max-width: 768px) {
        .portfolio-wrap { padding: 100px 24px 60px; }
        .portfolio-hero { grid-template-columns: 1fr; gap: 36px; }
        .portfolio-hero-right { position: static; }
        .related-grid { grid-template-columns: 1fr; }
        .portfolio-info-grid { grid-template-columns: 1fr 1fr; }
    }
</style>
@endpush

@section('content')

<div class="portfolio-wrap">

    <a href="{{ route('portfolios.index') }}" class="back-link">
        <span class="back-arrow">←</span>
        <span>Kembali ke Portfolio</span>
    </a>

    {{-- HERO --}}
    <div class="portfolio-hero">

        {{-- KIRI: Info --}}
        <div class="portfolio-hero-left">
            @if($portfolio->category)
            <div class="portfolio-category-badge">✦ {{ $portfolio->category }}</div>
            @endif

            <h1 class="portfolio-title">{{ $portfolio->title }}</h1>

            <p class="portfolio-desc">{{ $portfolio->description }}</p>

            {{-- CTA Buttons --}}
            <div class="portfolio-cta">
                @if($portfolio->url)
                    <a href="{{ $portfolio->url }}" class="cta-btn cta-btn-primary" target="_blank">↗ Live Demo</a>
                @endif
                @if($portfolio->github_url)
                    <a href="{{ $portfolio->github_url }}" class="cta-btn cta-btn-ghost" target="_blank">GitHub →</a>
                @endif
                @if(!$portfolio->url && !$portfolio->github_url)
                    <span class="cta-btn cta-btn-ghost" style="cursor:default; opacity:0.5;">🔒 Private Project</span>
                @endif
            </div>

            {{-- Info Cards --}}
            <div class="portfolio-info-grid">
                <div class="info-card">
                    <div class="info-label">Kategori</div>
                    <div class="info-value">{{ $portfolio->category ?? '—' }}</div>
                </div>
                <div class="info-card">
                    <div class="info-label">Tech Stack</div>
                    <div class="info-value">{{ count($portfolio->tech_stack_array) }} teknologi</div>
                </div>
                @if($portfolio->url)
                <div class="info-card">
                    <div class="info-label">Live URL</div>
                    <div class="info-value">
                        <a href="{{ $portfolio->url }}" target="_blank">{{ parse_url($portfolio->url, PHP_URL_HOST) }}</a>
                    </div>
                </div>
                @endif
                @if($portfolio->github_url)
                <div class="info-card">
                    <div class="info-label">Source Code</div>
                    <div class="info-value">
                        <a href="{{ $portfolio->github_url }}" target="_blank">GitHub →</a>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- KANAN: Gambar --}}
        <div class="portfolio-hero-right">
            @if($portfolio->image)
                <img src="{{ Storage::url($portfolio->image) }}" class="portfolio-cover" alt="{{ $portfolio->title }}">
            @else
                <div class="portfolio-cover-placeholder">◈</div>
            @endif
        </div>

    </div>

    {{-- TECH STACK --}}
    @if($portfolio->tech_stack_array)
    <div class="tech-section">
        <div class="tech-section-title">Tech Stack yang Digunakan</div>
        <div class="tech-grid">
            @foreach($portfolio->tech_stack_array as $tech)
            <div class="tech-chip">
                <div class="tech-chip-dot"></div>
                {{ $tech }}
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- RELATED PROJECTS --}}
    @if($related->count())
    <div class="related-section">
        <h2 class="related-title">Proyek <em>lainnya.</em></h2>
        <div class="related-grid">
            @foreach($related as $item)
            <a href="{{ route('portfolios.show', $item) }}" class="related-card">
                <div style="overflow:hidden">
                    @if($item->image)
                        <img src="{{ Storage::url($item->image) }}" class="related-img" alt="{{ $item->title }}">
                    @else
                        <div class="related-img-placeholder">◈</div>
                    @endif
                </div>
                <div class="related-body">
                    <h3 class="related-card-title">{{ $item->title }}</h3>
                    <p class="related-card-desc">{{ Str::limit($item->description, 80) }}</p>
                </div>
                <div class="related-card-footer">
                    @if($item->tech_stack_array)
                    <span>{{ implode(', ', array_slice($item->tech_stack_array, 0, 2)) }}</span>
                    @endif
                    <span class="related-arrow">→</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>

@endsection
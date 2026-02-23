@extends('layouts.app')
@section('title', 'Bagas Ariefia Pribady — Human Resource')

@push('styles')
    @vite(['resources/css/main.css'])
@endpush

@section('content')

{{-- HERO --}}
<section id="hero">
    {{-- KIRI: Teks --}}
    <div class="hero-left">
        <div class="hero-badge">Available for work</div>
        <h1 class="hero-title">
            People, <em>Systems</em>
            <span class="line-2">and Growth.</span>
        </h1>
        <p class="hero-desc">
            Saya seorang Human Resource yang membangun sistem Human Resource untuk menghubungkan people, process, dan business goals agar lebih terstruktur dan siap berkembang.
        </p>
        <div class="hero-actions">
            <a href="#blog" class="btn-primary">Baca Blog →</a>
            <a href="#contact" class="btn-ghost">Hubungi Saya</a>
        </div>
    </div>

    {{-- KANAN: Foto --}}
    <div class="hero-right">
        <div class="hero-photo-wrap">
            <div class="hero-photo-ring"></div>
            <div class="hero-photo-ring-2"></div>
            <img src="/images/foto.png" alt="Foto Profil" class="hero-photo">
            {{-- Ganti /images/foto.jpg dengan path foto kamu --}}
        </div>
    </div>

    <div class="scroll-indicator">
        <div class="scroll-line"></div>
        <span>scroll</span>
    </div>
</section>

{{-- ABOUT --}}
<section id="about">
    <div class="about-grid reveal">
        <div>
            <div class="section-label">About Me</div>
            <h2 class="about-title">Perubahan <em>nyata</em> dimulai dari sistem. yang <em>tepat<em></h2>
            <p class="about-text">Dengan pengalaman lebih dari empat tahun dalam membangun dan mengelola proses Human Resource secara end-to-end, termasuk rekrutmen dan onboarding, pengembangan talenta, manajemen kinerja, serta hubungan karyawan.</p>
            <p class="about-text">Saya berfokus pada perancangan praktik Human Resource yang memberikan nilai terukur di sepanjang siklus hidup karyawan.</p>
        </div>
        <div>
            <div class="about-stats">
                <div class="stat-item"><div class="stat-number">9+</div><div class="stat-label">Years Work Experience</div></div>
                <div class="stat-item"><div class="stat-number">10+</div><div class="stat-label"> Systems Built HR Processes & HRIS Implementation</div></div>
                <div class="stat-item"><div class="stat-number">50%</div><div class="stat-label">Effective Hiring Process</div></div>
                <div class="stat-item"><div class="stat-number">90+</div><div class="stat-label">Employees Managed Across End-to-End Lifecycle</div></div>
            </div>
        </div>
    </div>
</section>

{{-- SKILLS --}}
<section id="skills">
    <div class="skills-inner">
        <div class="reveal">
            <div class="section-label">Expertise</div>
            <h2 class="about-title">Kompetensi & <em>keahlian</em> yang saya kuasai.</h2>
        </div>
        <div class="skills-grid reveal">
            <div class="skill-category">
                <div class="skill-cat-title">Softskill</div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">Integrity</span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">Leadership</span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">People Development</span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">Communication</span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">Team Management</span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">Task Management </span></div></div>
                <!-- Kalau perlu tambah presentase <span class="skill-pct">90%</span></div><div class="skill-bar"><div class="skill-fill" data-width="0.90"></div> -->
            </div>
            <div class="skill-category">
                <div class="skill-cat-title">Softskill</div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">Talent Management</span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">Problem Solving</span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">Coaching</span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">Strategic Thinking</span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">Analytical Thinking</span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">Digital & HR technology fluency</span></div></div>
            </div>
            <div class="skill-category">
                <div class="skill-cat-title">Hardskill</div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">HRIS & Digital HR systems</span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">HR Strategy & Workforce planning</span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">Process automation & digital HR</span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">Compensation, Benefits </span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">HR policy & SOP Development </span></div></div>
                <div class="skill-item"><div class="skill-info"><span class="skill-name">SOP Development </span></div></div>
            </div>
        </div>
    </div>
</section>

{{-- ── PORTFOLIO ── --}}
<section id="portfolio">
    <div class="portfolio-header reveal">
        <div>
            <div class="section-label">Work</div>
            <h2 class="about-title">Proyek & <em>Portfolio.</em></h2>
            <p class="about-text" style="max-width: 480px; margin-bottom: 0;">
                Beberapa proyek pilihan yang pernah saya kerjakan.
            </p>
        </div>
        <a href="{{ route('portfolios.index') }}" class="view-all-link">Semua Portfolio →</a>
    </div>

    @if($portfolios->count())
    <div class="portfolio-grid reveal">
        @foreach($portfolios as $portfolio)
        <div class="portfolio-card">

            {{-- IMAGE / PLACEHOLDER --}}
            <div class="portfolio-img-wrap">
                @if($portfolio->image)
                    <img src="{{ Storage::url($portfolio->image) }}"
                         class="portfolio-img" alt="{{ $portfolio->title }}">
                @else
                    <div class="portfolio-img-placeholder"><span>◈</span></div>
                @endif

                {{-- OVERLAY --}}
                <div class="portfolio-overlay">
                    @if($portfolio->url)
                        <a href="{{ $portfolio->url }}" class="overlay-btn overlay-btn-primary" target="_blank">↗ Live Demo</a>
                    @endif
                    @if($portfolio->github_url)
                        <a href="{{ $portfolio->github_url }}" class="overlay-btn overlay-btn-ghost" target="_blank">GitHub</a>
                    @endif
                    @if(!$portfolio->url && !$portfolio->github_url)
                        <span class="overlay-btn overlay-btn-ghost" style="cursor:default;">Private Project</span>
                    @endif
                </div>
            </div>

            {{-- BODY --}}
            <div class="portfolio-body">
                @if($portfolio->tech_stack_array)
                <div class="portfolio-tags">
                    @foreach(array_slice($portfolio->tech_stack_array, 0, 4) as $tech)
                        <span class="portfolio-tag">{{ $tech }}</span>
                    @endforeach
                </div>
                @endif

                <h3 class="portfolio-title">{{ $portfolio->title }}</h3>
                <p class="portfolio-desc">{{ Str::limit($portfolio->description, 120) }}</p>

                <div class="portfolio-footer">
                    <div class="portfolio-links">
                        @if($portfolio->url)
                            <a href="{{ $portfolio->url }}" class="portfolio-link" target="_blank">↗ Demo</a>
                        @endif
                        @if($portfolio->github_url)
                            <a href="{{ $portfolio->github_url }}" class="portfolio-link" target="_blank">GitHub</a>
                        @endif
                    </div>
                    @if($portfolio->category)
                        <span class="portfolio-category">{{ $portfolio->category }}</span>
                    @endif
                </div>
            </div>

        </div>
        @endforeach
    </div>

    @else
    {{-- Tampilan saat belum ada portfolio --}}
    <div class="reveal" style="text-align:center; padding: 80px 0; color: var(--text-muted);">
        <div style="font-size: 40px; margin-bottom: 16px; opacity: 0.3;">◈</div>
        <p style="font-size: 13px; letter-spacing: 0.05em;">Belum ada portfolio. Tambahkan dari admin panel.</p>
    </div>
    @endif

</section>

{{-- ── EXPERIENCE ── --}}
<section id="experience">
    <div class="experience-inner">
        <div class="reveal">
            <div class="section-label">Journey</div>
            <h2 class="section-title">Pengalaman & <em>Pendidikan.</em></h2>
            <p class="section-sub">Perjalanan karir dan latar belakang pendidikan yang membentuk saya sebagai developer.</p>
        </div>

        <div class="experience-layout">

            {{-- KIRI: Timeline Pengalaman Kerja --}}
            <div class="timeline reveal">
                <div class="timeline-item">
                    <div class="timeline-period">2024 — Sekarang</div>
                    <div class="timeline-role">Head of Human Resource</div>
                    <div class="timeline-company">PT. TRASPAC Makmur Sejahtera · Full-time</div>
                    <p class="timeline-desc">
                        - Led end-to-end HR operations, including recruitment, performance management, employee
                        development, compensation & benefits, industrial relations, and SOP standardization.
                        <br> - Drove team development initiatives to strengthen collaboration, capability building, and overall
                        performance.
                        <br> - Initiated and managed the development of internal digital systems to support HR and business
                        operations (recruitment, employee services, inventory, accounting, and internal platforms).
                        <br> - Supported the company’s digital transformation by reducing manual processes, improving data
                        accuracy, and enabling more efficient decision-making through integrated systems.
                    </p>
                </div>

                <div class="timeline-item">
                    <div class="timeline-period">2024 — Sekarang</div>
                    <div class="timeline-role">Web & WordPress Developer</div>
                    <div class="timeline-company">Freelance · Remote</div>
                    <p class="timeline-desc">
                        Developed and maintained web-based application systems for client and supporting core public-sector operations.
                    </p>
                </div>

                <div class="timeline-item">
                    <div class="timeline-period">2021 — 2024</div>
                    <div class="timeline-role">Human Resource Development</div>
                    <div class="timeline-company">PT. TRASPAC Makmur Sejahtera · Full-time</div>
                    <p class="timeline-desc">
                        - Executed end-to-end Human Resources processes, including recruitment, employee
                        development, performance management, compensation & benefits, industrial relations, SOP
                        standardization, and personnel administration.
                        <br> - Supported the implementation of standardized HR procedures to improve operational
                        consistency, compliance, and efficiency.
                        <br> - Coordinated and managed a national-level program (TRASPAC Competition), handling
                        administration, stakeholder coordination, and operational execution.
                    </p>
                </div>

                <div class="timeline-item">
                    <div class="timeline-period">2019 — 2021</div>
                    <div class="timeline-role">Head of Fullstack Developer</div>
                    <div class="timeline-company">PT. TRASPAC Makmur Sejahtera · Full-time</div>
                    <p class="timeline-desc">
                        - Developed and maintained web-based application systems for central and local government
                        institutions, supporting core public-sector operations.
                        <br> - Designed and implemented multiple government platforms, including HRIS, employee
                        services, regional budgeting (APBD & RKPD), work planning, and national defense systems.
                        <br> - Built and maintained system integrations to ensure data consistency and interoperability
                        across platforms.
                        <br> - Utilized PHP (Laravel, CodeIgniter) and PostgreSQL to develop scalable, secure, and
                        maintainable web applications
                    </p>
                </div>

                <div class="timeline-item">
                    <div class="timeline-period">2016 — 2019</div>
                    <div class="timeline-role">Fullstack Developer</div>
                    <div class="timeline-company">PT. TRASPAC Makmur Sejahtera · Full-time</div>
                    <p class="timeline-desc">
                        - Supported the development and maintenance of web-based application systems for
                        Indonesian ministries and government institutions.
                        <br> - Assisted in implementing multiple public-sector systems, including HRIS, attendance, talent
                        management, workload analysis, employee services, and citizen services.
                        <br> - Contributed to system integration efforts to support data consistency across government
                        platforms.
                        <br> - Utilized PHP (Laravel, CodeIgniter) and PostgreSQL to develop scalable, secure, and
                        maintainable web applications
                    </p>
                </div>

            </div>

            {{-- KANAN: Pendidikan & Sertifikasi --}}
            <div class="exp-right reveal">

                <div class="exp-card">
                    <div class="exp-card-header">
                        <div class="exp-card-icon">🎓</div>
                        <span class="exp-card-year">2020 — 2023</span>
                    </div>
                    <div class="exp-card-title">S1 Teknik Informatika</div>
                    <div class="exp-card-sub">Universitas Widya Gama Malang · IPK 3.53/4.0</div>
                </div>

                <div class="exp-card">
                    <div class="exp-card-header">
                        <div class="exp-card-icon">🏅</div>
                        <span class="exp-card-year">2024</span>
                    </div>
                    <div class="exp-card-title">Certified Human Resource Professional</div>
                    <div class="exp-card-sub">Bizani x HR Indonesia</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- BLOG --}}
<section id="blog">
    <div class="blog-header reveal">
        <div>
            <div class="section-label">Latest Writing</div>
            <h2 class="about-title">Artikel & <em>insight</em> terbaru.</h2>
        </div>
        <a href="{{ route('posts.index') }}" class="view-all-link">Semua Artikel →</a>
    </div>

    @if($latestPosts->count())
    <div class="blog-grid reveal">
        @foreach($latestPosts as $post)
        <a href="{{ route('posts.show', $post->slug) }}" class="post-card">
            <div class="post-img-wrap">
                @if($post->image)
                    <img src="{{ Storage::url($post->image) }}" class="post-img" alt="{{ $post->title }}">
                @else
                    <div class="post-img-placeholder">No Image</div>
                @endif
            </div>
            <div class="post-body">
                @if($post->category)<div class="post-category">{{ $post->category }}</div>@endif
                <h3 class="post-title">{{ $post->title }}</h3>
                @if($post->excerpt)<p class="post-excerpt">{{ Str::limit($post->excerpt, 100) }}</p>@endif
                <div class="post-footer">
                    <span>{{ $post->published_at->format('d M Y') }}</span>
                    <span class="post-arrow">→</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    @else
    <div class="reveal" style="text-align:center; padding:60px 0; color:var(--text-muted); font-size:13px;">Belum ada artikel yang dipublish.</div>
    @endif
</section>

{{-- CONTACT --}}
<section id="contact">
    <div class="contact-inner reveal">
        <div class="section-label" style="justify-content:center">Get in Touch</div>
        <h2 class="contact-title">Mari <em>berkolaborasi.</em></h2>
        <p class="contact-desc">Terbuka untuk peluang freelance, full-time, atau sekadar diskusi tentang Dunia Human Resource dan teknologi. Jangan ragu untuk menghubungi saya!</p>
        <div class="contact-links">
            <a href="mailto:bagasstudy25@gmail.com" class="btn-primary">Kirim Email →</a>
            <a href="https://medium.com/@bagasadynotes" class="btn-ghost" target="_blank">Medium</a>
            <a href="https://www.linkedin.com/in/bagasady/" class="btn-ghost" target="_blank">LinkedIn</a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    const skillObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.querySelectorAll('.skill-fill').forEach((fill, i) => {
                    setTimeout(() => {
                        fill.style.transform = `scaleX(${fill.dataset.width})`;
                    }, i * 100);
                });
                skillObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });

    document.querySelectorAll('.skill-category').forEach(el => skillObserver.observe(el));
</script>
@endpush
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Nama Kamu — Developer')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #080b0f; --surface: #0e1318; --surface-2: #111820;
            --border: #1e2730; --border-glow: #2a9d8f44;
            --accent: #2a9d8f; --accent-light: #3dbfb0; --accent-dim: #2a9d8f18;
            --text: #e8edf2; --text-muted: #5a6a78; --text-dim: #8a9dac;
            --font-display: 'DM Serif Display', Georgia, serif;
            --font-mono: 'DM Mono', 'Courier New', monospace;
        }

        html { scroll-behavior: smooth; }
        body { background: var(--bg); color: var(--text); font-family: var(--font-mono); overflow-x: hidden; min-height: 100vh; }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 2px; }

        /* ── BACKGROUND ── */
        .bg-grid {
            position: fixed; inset: 0;
            background-image:
                linear-gradient(var(--border) 1px, transparent 1px),
                linear-gradient(90deg, var(--border) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse 100% 60% at 50% 0%, black 20%, transparent 80%);
            opacity: 0.35; pointer-events: none; z-index: 0;
        }

        .orb { position: fixed; border-radius: 50%; filter: blur(100px); pointer-events: none; z-index: 0; }
        .orb-1 { width: 500px; height: 500px; background: radial-gradient(circle, #2a9d8f10, transparent 70%); top: -150px; right: -100px; animation: orbFloat 12s ease-in-out infinite; }
        .orb-2 { width: 400px; height: 400px; background: radial-gradient(circle, #1a4a8a10, transparent 70%); bottom: 20%; left: -100px; animation: orbFloat 15s ease-in-out infinite reverse; }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(20px, 20px); }
        }

        /* ── NAVBAR ── */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            padding: 20px 48px; display: flex; align-items: center; justify-content: space-between;
            background: rgba(8, 11, 15, 0.85); backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border); transition: all 0.3s;
        }

        .nav-logo { font-family: var(--font-display); font-size: 22px; color: var(--text); text-decoration: none; }
        .nav-logo span { color: var(--accent); }

        .nav-links { display: flex; align-items: center; gap: 36px; list-style: none; }
        .nav-links a {
            font-size: 11px; letter-spacing: 0.12em; text-transform: uppercase;
            color: var(--text-muted); text-decoration: none; transition: color 0.2s; position: relative;
        }
        .nav-links a::after {
            content: ''; position: absolute; bottom: -4px; left: 0; right: 0;
            height: 1px; background: var(--accent); transform: scaleX(0); transition: transform 0.2s;
        }
        .nav-links a:hover { color: var(--text); }
        .nav-links a:hover::after, .nav-links a.active::after { transform: scaleX(1); }
        .nav-links a.active { color: var(--accent); }

        /* ── FOOTER ── */
        footer {
            position: relative; z-index: 1; margin-top: auto;
            padding: 28px 48px; border-top: 1px solid var(--border);
            display: flex; justify-content: space-between; align-items: center;
            font-size: 11px; color: var(--text-muted); letter-spacing: 0.05em;
        }
        footer a { color: var(--text-muted); text-decoration: none; transition: color 0.2s; }
        footer a:hover { color: var(--accent); }

        /* ── UTILITIES (dipakai di semua halaman) ── */
        .section-label {
            display: inline-flex; align-items: center; gap: 12px;
            font-size: 10px; letter-spacing: 0.2em; text-transform: uppercase;
            color: var(--accent); margin-bottom: 20px;
        }
        .section-label::before { content: ''; width: 32px; height: 1px; background: var(--accent); }

        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--accent); color: #000; text-decoration: none;
            padding: 13px 24px; border-radius: 8px;
            font-family: var(--font-mono); font-size: 11px; font-weight: 500;
            letter-spacing: 0.12em; text-transform: uppercase; transition: all 0.2s;
        }
        .btn-primary:hover { background: var(--accent-light); transform: translateY(-2px); box-shadow: 0 8px 28px rgba(42,157,143,0.4); }

        .btn-ghost {
            display: inline-flex; align-items: center; gap: 8px;
            color: var(--text-dim); text-decoration: none;
            padding: 13px 24px; border-radius: 8px; border: 1px solid var(--border);
            font-family: var(--font-mono); font-size: 11px;
            letter-spacing: 0.12em; text-transform: uppercase; transition: all 0.2s;
        }
        .btn-ghost:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-dim); }

        .reveal {
            opacity: 0; transform: translateY(24px);
            transition: opacity 0.8s cubic-bezier(0.16,1,0.3,1), transform 0.8s cubic-bezier(0.16,1,0.3,1);
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.8); }
        }

        @media (max-width: 768px) {
            nav { padding: 16px 24px; }
            footer { flex-direction: column; gap: 8px; text-align: center; padding: 24px; }
            .nav-links { gap: 20px; }
        }
    </style>

    @stack('styles')
</head>
<body>

    <div class="bg-grid"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script>
        // Scroll reveal — berlaku di semua halaman
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (entry.isIntersecting) {
                    setTimeout(() => entry.target.classList.add('visible'), i * 80);
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
    </script>

    @stack('scripts')

</body>
</html>
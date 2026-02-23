<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #080b0f;
            --surface: #0e1318;
            --border: #1e2730;
            --border-glow: #2a9d8f44;
            --accent: #2a9d8f;
            --accent-light: #3dbfb0;
            --accent-dim: #2a9d8f22;
            --text: #e8edf2;
            --text-muted: #5a6a78;
            --text-dim: #8a9dac;
            --error: #e05c5c;
            --font-display: 'DM Serif Display', Georgia, serif;
            --font-mono: 'DM Mono', 'Courier New', monospace;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--font-mono);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Animated background grid */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(var(--border) 1px, transparent 1px),
                linear-gradient(90deg, var(--border) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 30%, transparent 100%);
            opacity: 0.4;
            animation: gridDrift 20s linear infinite;
        }

        @keyframes gridDrift {
            0% { background-position: 0 0; }
            100% { background-position: 48px 48px; }
        }

        /* Glow orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            animation: orbFloat 8s ease-in-out infinite;
        }

        .orb-1 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, #2a9d8f18, transparent 70%);
            top: -100px;
            left: -100px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, #1a4a8a18, transparent 70%);
            bottom: -80px;
            right: -80px;
            animation-delay: -4s;
        }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(20px, 20px); }
        }

        /* Card */
        .card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            padding: 0 20px;
            animation: cardReveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
            transform: translateY(24px);
        }

        @keyframes cardReveal {
            to { opacity: 1; transform: translateY(0); }
        }

        .card-inner {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 40px;
            position: relative;
            overflow: hidden;
            box-shadow:
                0 0 0 1px var(--border-glow),
                0 24px 48px rgba(0,0,0,0.6),
                inset 0 1px 0 rgba(255,255,255,0.04);
        }

        /* Top accent line */
        .card-inner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 20%;
            right: 20%;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent), transparent);
        }

        /* Header */
        .header {
            margin-bottom: 36px;
            animation: fadeUp 0.6s 0.2s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 10px;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--accent);
            background: var(--accent-dim);
            border: 1px solid var(--border-glow);
            padding: 4px 10px;
            border-radius: 100px;
            margin-bottom: 16px;
        }

        .badge::before {
            content: '';
            width: 5px;
            height: 5px;
            background: var(--accent);
            border-radius: 50%;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.8); }
        }

        h1 {
            font-family: var(--font-display);
            font-size: 32px;
            font-weight: 400;
            color: var(--text);
            line-height: 1.2;
            margin-bottom: 8px;
        }

        h1 em {
            font-style: italic;
            color: var(--accent-light);
        }

        .subtitle {
            font-size: 12px;
            color: var(--text-muted);
            letter-spacing: 0.05em;
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .form-group:nth-child(1) { animation-delay: 0.3s; }
        .form-group:nth-child(2) { animation-delay: 0.4s; }
        .form-group:nth-child(3) { animation-delay: 0.5s; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        label {
            display: block;
            font-size: 11px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px 16px;
            font-family: var(--font-mono);
            font-size: 13px;
            color: var(--text);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            letter-spacing: 0.02em;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-dim), 0 0 16px var(--accent-dim);
        }

        input[type="email"]::placeholder,
        input[type="password"]::placeholder {
            color: var(--text-muted);
        }

        /* Remember me */
        .remember {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            animation: fadeUp 0.6s 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .checkbox-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        input[type="checkbox"] {
            appearance: none;
            width: 16px;
            height: 16px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }

        input[type="checkbox"]:checked {
            background: var(--accent);
            border-color: var(--accent);
        }

        input[type="checkbox"]:checked::after {
            content: '✓';
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: white;
            font-weight: bold;
        }

        .checkbox-label {
            font-size: 12px;
            color: var(--text-dim);
            letter-spacing: 0.03em;
            text-transform: none;
            margin: 0;
        }

        /* Submit button */
        .btn-submit {
            width: 100%;
            background: var(--accent);
            color: #000;
            border: none;
            border-radius: 8px;
            padding: 13px;
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            overflow: hidden;
            animation: fadeUp 0.6s 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent);
            opacity: 0;
            transition: opacity 0.2s;
        }

        .btn-submit:hover {
            background: var(--accent-light);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(42, 157, 143, 0.35);
        }

        .btn-submit:hover::before { opacity: 1; }
        .btn-submit:active { transform: translateY(0); }

        /* Error messages */
        .error-msg {
            font-size: 11px;
            color: var(--error);
            margin-top: 6px;
            letter-spacing: 0.03em;
        }

        .alert-error {
            background: rgba(224, 92, 92, 0.08);
            border: 1px solid rgba(224, 92, 92, 0.2);
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 12px;
            color: var(--error);
            margin-bottom: 24px;
            letter-spacing: 0.03em;
        }

        /* Footer */
        .card-footer {
            margin-top: 28px;
            text-align: center;
            font-size: 11px;
            color: var(--text-muted);
            letter-spacing: 0.05em;
            animation: fadeUp 0.6s 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .card-footer a {
            color: var(--accent);
            text-decoration: none;
            transition: color 0.2s;
        }

        .card-footer a:hover { color: var(--accent-light); }

        /* Corner decoration */
        .corner {
            position: absolute;
            width: 20px;
            height: 20px;
            opacity: 0.4;
        }
        .corner-tl { top: 12px; left: 12px; border-top: 1px solid var(--accent); border-left: 1px solid var(--accent); }
        .corner-br { bottom: 12px; right: 12px; border-bottom: 1px solid var(--accent); border-right: 1px solid var(--accent); }
    </style>
</head>
<body>

    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <div class="card">
        <div class="card-inner">
            <div class="corner corner-tl"></div>
            <div class="corner corner-br"></div>

            <div class="header">
                <div class="badge">Admin Access</div>
                <h1>Welcome <em>back</em></h1>
                <p class="subtitle">Sign in to manage your content</p>
            </div>

            {{-- Session Error --}}
            @if (session('status'))
                <div class="alert-error">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-wrap">
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="admin@email.com"
                               autofocus
                               autocomplete="username">
                    </div>
                    @error('email')
                        <p class="error-msg">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="••••••••••"
                               autocomplete="current-password">
                    </div>
                    @error('password')
                        <p class="error-msg">{{ $message }}</p>
                    @enderror
                </div>

                <div class="remember">
                    <label class="checkbox-wrap">
                        <input type="checkbox" name="remember">
                        <span class="checkbox-label">Keep me signed in</span>
                    </label>
                </div>

                <button type="submit" class="btn-submit">
                    Enter Dashboard →
                </button>
            </form>

            <div class="card-footer">
                <a href="{{ route('home') }}">← Back to website</a>
            </div>
        </div>
    </div>

</body>
</html>
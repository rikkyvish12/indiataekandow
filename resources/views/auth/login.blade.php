<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Sign In | India Taekwondo</title>
    @php
        $logoUrl = (!empty($defaults) && !empty($defaults->logo)) ? $defaults->logo : asset('assets/web_logo.png');
    @endphp
    <link rel="icon" type="image/png" href="{{ $logoUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('css/fontawesome.css') }}">
    <style>
        :root {
            --tkd-white: #ffffff;
            --tkd-bg: #fafcff;
            --tkd-tint: #f3f6fc;
            --tkd-tint-2: #eaf0fa;
            --tkd-border: #e1e8f4;
            --tkd-border-strong: #cdd7ea;
            --tkd-navy: #0f1f3d;
            --tkd-ink: #2c3a54;
            --tkd-muted: #5b6984;
            --tkd-red: #e11d48;
            --tkd-red-dark: #be123c;
            --tkd-red-soft: #fff1f4;
            --tkd-blue: #1d4ed8;
            --tkd-blue-soft: #eff6ff;
            --tkd-saffron: #ff9933;
            --tkd-green: #15803d;
            --tkd-display: 'Outfit', 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --tkd-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --tkd-ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: var(--tkd-body);
            font-weight: 400;
            color: var(--tkd-ink);
            background: linear-gradient(145deg, #ffffff 0%, #f5f8ff 55%, #eef4ff 100%);
            -webkit-font-smoothing: antialiased;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow-x: hidden;
        }

        /* India Tricolor Top Bar */
        .tricolor-bar {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            height: 3.5px;
            width: 100%;
            position: relative;
            z-index: 10;
        }
        .tricolor-bar span:nth-child(1) { background: var(--tkd-saffron); }
        .tricolor-bar span:nth-child(2) { background: #ffffff; }
        .tricolor-bar span:nth-child(3) { background: var(--tkd-green); }

        /* Ambient Daylight Court Background */
        .auth-bg {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(75px);
            animation: floatOrb 12s ease-in-out infinite alternate;
        }
        .orb-red {
            width: 380px;
            height: 380px;
            top: -100px;
            left: -80px;
            background: rgba(225, 29, 72, 0.08);
        }
        .orb-blue {
            width: 440px;
            height: 440px;
            bottom: -140px;
            right: -60px;
            background: rgba(29, 78, 216, 0.09);
            animation-delay: -5s;
        }
        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(24px, 16px) scale(1.07); }
        }
        .court-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }

        /* Main Center Stage */
        .auth-wrap {
            position: relative;
            z-index: 2;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 20px;
        }

        .auth-shell {
            position: relative;
            width: 100%;
            max-width: 960px;
            background: var(--tkd-white);
            border: 1px solid var(--tkd-border);
            border-radius: 22px;
            box-shadow: 0 24px 60px rgba(15, 31, 61, 0.11);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            animation: cardIn 0.55s var(--tkd-ease);
        }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .auth-shell::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--tkd-red), var(--tkd-blue));
            z-index: 3;
        }

        /* Left Column: Sign In Form */
        .auth-form-pane {
            padding: clamp(28px, 4.5vw, 48px);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 500;
            color: var(--tkd-muted);
            text-decoration: none;
            margin-bottom: 24px;
            transition: color 0.2s ease, transform 0.2s var(--tkd-ease);
            align-self: flex-start;
        }
        .back-link:hover {
            color: var(--tkd-red);
            transform: translateX(-2px);
        }

        .auth-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 13px;
            border-radius: 999px;
            background: var(--tkd-tint);
            border: 1px solid var(--tkd-border);
            color: var(--tkd-navy);
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 14px;
            align-self: flex-start;
        }
        .live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--tkd-red);
            box-shadow: 0 0 0 0 rgba(225, 29, 72, 0.45);
            animation: pulseDot 2s infinite;
        }
        @keyframes pulseDot {
            0% { box-shadow: 0 0 0 0 rgba(225, 29, 72, 0.45); }
            70% { box-shadow: 0 0 0 7px rgba(225, 29, 72, 0); }
            100% { box-shadow: 0 0 0 0 rgba(225, 29, 72, 0); }
        }

        .auth-title {
            font-family: var(--tkd-display);
            font-size: 32px;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--tkd-navy);
            margin: 0 0 6px;
            line-height: 1.15;
        }
        .auth-sub {
            font-size: 14.5px;
            color: var(--tkd-muted);
            margin: 0 0 28px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 18px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--tkd-navy);
            margin-bottom: 7px;
        }
        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-icon {
            position: absolute;
            left: 14px;
            color: var(--tkd-muted);
            font-size: 14px;
            pointer-events: none;
            transition: color 0.2s ease;
        }
        .form-input {
            width: 100%;
            height: 46px;
            padding: 0 44px 0 42px;
            border-radius: 12px;
            border: 1px solid var(--tkd-border-strong);
            background: var(--tkd-bg);
            color: var(--tkd-navy);
            font-family: var(--tkd-body);
            font-size: 14.5px;
            font-weight: 400;
            outline: none;
            transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
        }
        .form-input::placeholder {
            color: #8c98b0;
        }
        .form-input:focus {
            background: var(--tkd-white);
            border-color: var(--tkd-blue);
            box-shadow: 0 0 0 4px rgba(29, 78, 216, 0.1);
        }
        .form-input:focus + .input-icon,
        .input-wrap:focus-within .input-icon {
            color: var(--tkd-blue);
        }
        .form-input.is-invalid {
            border-color: var(--tkd-red);
            background: var(--tkd-red-soft);
        }

        .toggle-pw-btn {
            position: absolute;
            right: 10px;
            width: 32px;
            height: 32px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: var(--tkd-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.2s ease, background 0.2s ease;
        }
        .toggle-pw-btn:hover {
            color: var(--tkd-navy);
            background: var(--tkd-tint);
        }

        .error-text {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--tkd-red);
        }

        .form-row-opts {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 6px 0 24px;
            font-size: 13px;
        }
        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--tkd-ink);
            cursor: pointer;
            user-select: none;
        }
        .remember-label input {
            width: 16px;
            height: 16px;
            accent-color: var(--tkd-red);
            cursor: pointer;
        }

        .submit-btn {
            width: 100%;
            height: 48px;
            border: 0;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--tkd-red) 0%, #f43f5e 100%);
            color: #ffffff;
            font-family: var(--tkd-body);
            font-size: 14.5px;
            font-weight: 500;
            letter-spacing: 0.02em;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(225, 29, 72, 0.25);
            transition: transform 0.22s var(--tkd-ease), box-shadow 0.22s ease, filter 0.2s ease;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(225, 29, 72, 0.34);
            filter: brightness(1.03);
        }
        .submit-btn:active {
            transform: translateY(0);
        }
        .submit-btn i {
            font-size: 12px;
            transition: transform 0.22s var(--tkd-ease);
        }
        .submit-btn:hover i {
            transform: translateX(4px);
        }

        .auth-footer-note {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--tkd-border);
            font-size: 13px;
            color: var(--tkd-muted);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .auth-footer-note a {
            color: var(--tkd-blue);
            font-weight: 500;
            text-decoration: none;
        }
        .auth-footer-note a:hover {
            color: var(--tkd-red);
            text-decoration: underline;
        }

        /* Right Column: Branded Light Showcase */
        .auth-brand-pane {
            position: relative;
            background: linear-gradient(145deg, #f7faff 0%, #edf3fe 100%);
            border-left: 1px solid var(--tkd-border);
            padding: clamp(28px, 4.5vw, 48px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
        }
        .brand-logo-card {
            position: relative;
            z-index: 2;
            width: 156px;
            height: 156px;
            border-radius: 28px;
            background: var(--tkd-white);
            border: 1px solid var(--tkd-border);
            box-shadow: 0 16px 36px rgba(15, 31, 61, 0.09);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px;
            margin-bottom: 24px;
        }
        .brand-logo-card img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        .brand-heading {
            position: relative;
            z-index: 2;
            font-family: var(--tkd-display);
            font-size: 26px;
            font-weight: 600;
            letter-spacing: -0.015em;
            color: var(--tkd-navy);
            margin: 0 0 8px;
        }
        .brand-heading span {
            background: linear-gradient(120deg, var(--tkd-red), var(--tkd-blue));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .brand-desc {
            position: relative;
            z-index: 2;
            font-size: 14px;
            line-height: 1.65;
            color: var(--tkd-muted);
            max-width: 310px;
            margin: 0 0 24px;
        }
        .brand-pills {
            position: relative;
            z-index: 2;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
            margin-bottom: 22px;
        }
        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid var(--tkd-border);
            font-size: 12px;
            font-weight: 500;
            color: var(--tkd-navy);
            box-shadow: 0 4px 12px rgba(15, 31, 61, 0.04);
        }
        .brand-pill i.dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
        }
        .brand-pill i.red { background: var(--tkd-red); }
        .brand-pill i.blue { background: var(--tkd-blue); }
        .brand-pill i.green { background: var(--tkd-green); }

        .brand-flag-note {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 500;
            color: var(--tkd-muted);
        }
        .mini-flag {
            display: inline-flex;
            flex-direction: column;
            width: 16px;
            height: 11px;
            border-radius: 2px;
            overflow: hidden;
            border: 1px solid rgba(15, 31, 61, 0.15);
        }
        .mini-flag i { flex: 1; display: block; }
        .mini-flag i:nth-child(1) { background: var(--tkd-saffron); }
        .mini-flag i:nth-child(2) { background: #ffffff; }
        .mini-flag i:nth-child(3) { background: var(--tkd-green); }

        @media (max-width: 820px) {
            .auth-shell {
                grid-template-columns: 1fr;
                max-width: 460px;
            }
            .auth-brand-pane {
                order: -1;
                border-left: 0;
                border-bottom: 1px solid var(--tkd-border);
                padding: 28px 24px;
            }
            .brand-logo-card {
                width: 96px;
                height: 96px;
                border-radius: 20px;
                padding: 12px;
                margin-bottom: 14px;
            }
            .brand-desc, .brand-pills { display: none; }
        }
    </style>
</head>
<body>
    <div class="tricolor-bar" aria-hidden="true"><span></span><span></span><span></span></div>

    <div class="auth-bg" aria-hidden="true">
        <div class="orb orb-red"></div>
        <div class="orb orb-blue"></div>
        <svg class="court-svg" viewBox="0 0 1440 800" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <polygon points="1040,90 1280,90 1400,310 1280,550 1040,550 920,310" stroke="rgba(29,78,216,0.07)" stroke-width="2"/>
            <polygon points="1075,135 1245,135 1335,310 1245,505 1075,505 985,310" stroke="rgba(225,29,72,0.07)" stroke-width="1.5"/>
        </svg>
    </div>

    <main class="auth-wrap">
        <div class="auth-shell">
            {{-- Left: Sign In Form --}}
            <div class="auth-form-pane">
                <a href="{{ url('/') }}" class="back-link">
                    <i class="fas fa-arrow-left"></i> Back to India Taekwondo
                </a>

                <div class="auth-badge">
                    <span class="live-dot"></span>
                    <span>Official Administration Portal</span>
                </div>

                <h1 class="auth-title">Welcome back</h1>
                <p class="auth-sub">Sign in with your authorized India Taekwondo credentials to manage events, news, and records.</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-wrap">
                            <i class="far fa-envelope input-icon"></i>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-input @error('email') is-invalid @enderror"
                                placeholder="name@indiataekwondo.com"
                                required
                                autocomplete="email"
                                autofocus>
                        </div>
                        @error('email')
                            <div class="error-text" role="alert">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-wrap">
                            <i class="fas fa-lock input-icon"></i>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-input @error('password') is-invalid @enderror"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password">
                            <button type="button" class="toggle-pw-btn" id="togglePasswordBtn" aria-label="Show password">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="error-text" role="alert">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="form-row-opts">
                        <label class="remember-label">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span>Keep me signed in</span>
                        </label>
                    </div>

                    <button type="submit" class="submit-btn">
                        <span>Log In</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <div class="auth-footer-note">
                    <span>Looking for Athlete UID?</span>
                    <a href="https://portal.indiataekwondo.com/register" target="_blank" rel="noopener noreferrer">
                        UID Registration <i class="fas fa-external-link-alt" style="font-size: 11px;"></i>
                    </a>
                </div>
            </div>

            {{-- Right: Branded Light Showcase --}}
            <div class="auth-brand-pane">
                <div class="brand-logo-card">
                    <img src="{{ $logoUrl }}" alt="India Taekwondo" onerror="this.onerror=null;this.src='{{ asset('assets/web_logo.png') }}';">
                </div>
                <h2 class="brand-heading">India <span>Taekwondo</span></h2>
                <p class="brand-desc">
                    Official Member National Association of World Taekwondo — empowering athletes, coaches, and referees across India.
                </p>
                <div class="brand-pills">
                    <span class="brand-pill"><i class="dot red"></i> Kyorugi</span>
                    <span class="brand-pill"><i class="dot blue"></i> Poomsae</span>
                    <span class="brand-pill"><i class="dot green"></i> Para Taekwondo</span>
                </div>
                <div class="brand-flag-note">
                    <span class="mini-flag"><i></i><i></i><i></i></span>
                    <span>Official Sports Portal · &copy; {{ now()->year }}</span>
                </div>
            </div>
        </div>
    </main>

    <script>
        (function () {
            var pw = document.getElementById('password');
            var btn = document.getElementById('togglePasswordBtn');
            if (pw && btn) {
                btn.addEventListener('click', function () {
                    var isHidden = pw.type === 'password';
                    pw.type = isHidden ? 'text' : 'password';
                    var icon = btn.querySelector('i');
                    if (icon) icon.className = isHidden ? 'far fa-eye-slash' : 'far fa-eye';
                    btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
                });
            }
        })();
    </script>
</body>
</html>

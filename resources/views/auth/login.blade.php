<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ចូលប្រព័ន្ធគ្រប់គ្រងឯកសាររដ្ឋបាលអេឡិចត្រូនិក RPITSSVR">
    <title>ចូលប្រព័ន្ធ – EADMS | RPITSSVR</title>

    {{-- Google Fonts: Inter (Latin) + Noto Sans Khmer / Battambang --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Noto+Sans+Khmer:wght@300;400;500;600;700&family=Battambang:wght@400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ── Background ── */
        .login-bg {
            background:
                radial-gradient(ellipse at 20% 80%, rgba(201,162,39,0.10) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 20%, rgba(26,58,92,0.22) 0%, transparent 50%),
                linear-gradient(135deg, #071525 0%, #0D2137 45%, #1A3A5C 100%);
        }
        .pattern-overlay {
            background-image: repeating-linear-gradient(
                45deg, transparent, transparent 30px,
                rgba(255,255,255,0.011) 30px, rgba(255,255,255,0.011) 31px
            );
        }

        /* ── Card ── */
        .login-card {
            background: #FFFFFF;
            border: 1px solid rgba(201,162,39,0.18);
        }
        .gold-divider {
            background: linear-gradient(90deg, transparent, rgba(201,162,39,0.65), transparent);
            height: 1.5px;
        }

        /* ── Input field ── */
        .input-field {
            width: 100%;
            padding: 0.875rem 1.125rem 0.875rem 3.125rem;
            border: 2px solid #CBD5E1;
            border-radius: 0.75rem;
            font-size: 1.0625rem;           /* ~17px — large, easy to read */
            color: #0F172A;
            background-color: #F8FAFC;
            transition: border-color 0.15s, box-shadow 0.15s, background-color 0.15s;
            outline: none;
            font-family: 'Inter', 'Siemreap', sans-serif;
            line-height: 1.5;
        }
        .input-field::placeholder {
            color: #64748B;
            font-size: 0.9375rem;
        }
        .input-field:focus {
            border-color: #0D2137;
            background-color: #FFFFFF;
            box-shadow: 0 0 0 4px rgba(13,33,55,0.09);
        }
        .input-field.is-error {
            border-color: #EF4444;
            box-shadow: 0 0 0 4px rgba(239,68,68,0.08);
        }

        /* ── Submit button ── */
        .login-btn {
            width: 100%;
            padding: 1rem 1.5rem;
            background: linear-gradient(135deg, #0D2137 0%, #1A3A5C 100%);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 1.125rem;            /* ~18px */
            border-radius: 0.75rem;
            border: none;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
            font-family: 'Siemreap', 'Kantumruy Pro', sans-serif;
            letter-spacing: 0.01em;
            line-height: 1.4;
        }
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(13,33,55,0.35);
        }
        .login-btn:active { transform: translateY(0); }

        /* ── Floating orbs ── */
        .floating-orb {
            position: absolute;
            border-radius: 50%;
            background: rgba(201,162,39,0.06);
            animation: floatOrb 7s ease-in-out infinite;
        }
        @keyframes floatOrb {
            0%, 100% { transform: translateY(0) scale(1); }
            50%       { transform: translateY(-18px) scale(1.04); }
        }

        /* ── Khmer heading font ── */
        .font-khmer-title {
            font-family: 'Inter', system-ui, 'Noto Sans Khmer', 'Battambang', sans-serif;
            font-weight: 700;
        }
        /* ── Khmer body font ── */
        .font-khmer-body {
            font-family: 'Inter', system-ui, 'Noto Sans Khmer', 'Battambang', sans-serif;
        }

        /* ── Form label ── */
        .field-label {
            display: block;
            font-size: 1rem;                /* 16px */
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 0.5rem;
            font-family: 'Siemreap', 'Inter', sans-serif;
        }

        /* ── Helper / hint text ── */
        .hint-text {
            font-size: 0.8125rem;
            color: #475569;
            font-weight: 500;
            margin-top: 0.375rem;
            font-family: 'Siemreap', 'Inter', sans-serif;
            line-height: 1.5;
        }
    </style>
</head>
<body class="min-h-screen login-bg pattern-overlay flex items-center justify-center p-4 py-8 relative overflow-hidden"
      style="font-family:'Siemreap','Kantumruy Pro','Inter',sans-serif;">

    {{-- Floating orbs --}}
    <div class="floating-orb w-80 h-80 -top-24 -left-24" style="animation-delay:0s;"></div>
    <div class="floating-orb w-52 h-52 top-1/4 -right-16" style="animation-delay:2.5s;"></div>
    <div class="floating-orb w-72 h-72 -bottom-28 left-1/3" style="animation-delay:5s;"></div>

    {{-- ── Outer wrapper: max-w-xl for a spacious desktop card ── --}}
    <div class="w-full relative z-10" style="max-width:36rem;">

        {{-- Flash: logout success --}}
        @if(session('success'))
            <div class="alert alert-success mb-5 font-khmer-body">
                <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- ══════════ LOGIN CARD ══════════ --}}
        <div class="login-card rounded-2xl shadow-2xl overflow-hidden">

            {{-- ── Header / Branding ── --}}
            <div style="background:linear-gradient(160deg,#071525 0%,#0D2137 50%,#1A3A5C 100%); padding:2.25rem 2.5rem 2rem; text-align:center;">

                {{-- Official RPITSSVR Logo --}}
                <div style="margin-bottom:1.25rem; display:inline-block;">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="RPITSSVR Official Logo"
                         style="width:108px; height:108px; object-fit:contain; display:block; filter:drop-shadow(0 4px 18px rgba(0,0,0,0.5));">
                </div>

                <h1 style="font-size:1.5rem; font-weight:800; color:#F0C94A; letter-spacing:0.1em; margin:0 0 0.25rem; font-family:'Inter',sans-serif; line-height:1.2;">
                    RPITSSVR
                </h1>
                <p style="font-size:0.6875rem; color:rgba(255,255,255,0.7); letter-spacing:0.07em; margin:0 0 1rem; font-family:'Inter',sans-serif; line-height:1.6; padding:0 1rem; text-transform:uppercase;">
                    Regional Polytechnic Institute of Techo Sen Svay Rieng Vocational
                </p>

                <div class="gold-divider mx-auto" style="width:65%; margin-bottom:1rem;"></div>

                {{-- Khmer system name --}}
                <p class="font-khmer-title" style="font-size:0.9375rem; color:#F0C94A; margin:0 0 0.25rem; line-height:1.6;">
                    ប្រព័ន្ធគ្រប់គ្រងឯកសាររដ្ឋបាលអេឡិចត្រូនិក
                </p>
                <p style="font-size:0.65rem; color:rgba(255,255,255,0.6); letter-spacing:0.07em; margin:0; font-family:'Inter',sans-serif; text-transform:uppercase;">
                    Electronic Administrative Document Management System
                </p>
            </div>

            {{-- ── Form Body ── --}}
            <div style="padding:2.25rem 2.5rem 2.5rem;">

                {{-- Section heading --}}
                <h2 class="font-khmer-title font-bold" style="font-size:1.375rem; color:#0F172A; margin:0 0 0.25rem; line-height:1.5;">
                    ចូលប្រព័ន្ធ
                </h2>
                <p class="font-khmer-body" style="font-size:0.9375rem; color:#475569; font-weight:500; margin:0 0 1.75rem; line-height:1.6;">
                    បញ្ចូល Username ឬ អ៊ីមែល និង លេខសម្ងាត់របស់អ្នក
                </p>

                {{-- Error banner --}}
                @if ($errors->has('login'))
                    <div class="alert alert-error mb-5 font-khmer-body" style="font-size:0.9375rem;">
                        <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
                        {{ $errors->first('login') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" id="login-form">
                    @csrf

                    {{-- ── Username / Email ── --}}
                    <div style="margin-bottom:1.375rem;">
                        <label for="login" class="field-label">
                            Username ឬ អ៊ីមែល&nbsp;<span style="color:#EF4444; font-family:'Inter',sans-serif;">*</span>
                        </label>
                        <div style="position:relative;">
                            <span style="position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:#64748B; pointer-events:none;">
                                <i data-lucide="user" class="w-5 h-5"></i>
                            </span>
                            <input
                                type="text"
                                id="login"
                                name="login"
                                value="{{ old('login') }}"
                                autocomplete="username"
                                autofocus
                                placeholder="admin  ឬ  admin@rpitssvr.edu.kh"
                                class="input-field {{ $errors->has('login') ? 'is-error' : '' }}"
                                required
                            >
                        </div>
                        <p class="hint-text">
                            អ្នកអាចប្រើ Username (ឧ.&nbsp;<strong style="color:#0F172A; font-family:'Inter',sans-serif;">admin</strong>) ឬ Email address
                        </p>
                    </div>

                    {{-- ── Password ── --}}
                    <div style="margin-bottom:1.5rem;" x-data="{ showPwd: false }">
                        <label for="password" class="field-label">
                            លេខសម្ងាត់&nbsp;<span style="color:#EF4444; font-family:'Inter',sans-serif;">*</span>
                        </label>
                        <div style="position:relative;">
                            <span style="position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:#64748B; pointer-events:none;">
                                <i data-lucide="lock" class="w-5 h-5"></i>
                            </span>
                            <input
                                :type="showPwd ? 'text' : 'password'"
                                id="password"
                                name="password"
                                autocomplete="current-password"
                                placeholder="••••••••••••"
                                class="input-field {{ $errors->has('password') ? 'is-error' : '' }}"
                                style="padding-right:3.5rem;"
                                required
                            >
                            {{-- Toggle visibility --}}
                            <button type="button" @click="showPwd = !showPwd"
                                style="position:absolute; right:1rem; top:50%; transform:translateY(-50%); color:#64748B; background:none; border:none; cursor:pointer; padding:0; display:flex; line-height:0; transition:color 0.15s;"
                                onmouseover="this.style.color='#0F172A'" onmouseout="this.style.color='#64748B'">
                                <i x-show="!showPwd" data-lucide="eye" class="w-5 h-5"></i>
                                <i x-show="showPwd" data-lucide="eye-off" class="w-5 h-5" style="display:none;"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="hint-text" style="color:#EF4444; margin-top:0.375rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ── Remember Me ── --}}
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem;">
                        <label class="font-khmer-body" style="display:flex; align-items:center; gap:0.5625rem; cursor:pointer; font-size:0.9375rem; color:#1E293B; font-weight:600;">
                            <input type="checkbox" name="remember" id="remember"
                                style="width:1.125rem; height:1.125rem; accent-color:#0D2137; cursor:pointer; flex-shrink:0; border-radius:0.25rem;">
                            រក្សាទុកការចូល
                        </label>
                        <span style="font-size:0.75rem; color:#64748B; font-weight:600; font-family:'Inter',sans-serif;">EADMS v1.0 · 2025</span>
                    </div>

                    {{-- ── Submit Button ── --}}
                    <button type="submit" id="login-submit-btn" class="login-btn">
                        <span style="display:flex; align-items:center; justify-content:center; gap:0.625rem;">
                            <i data-lucide="log-in" class="w-5 h-5"></i>
                            ចូលប្រព័ន្ធ
                        </span>
                    </button>
                </form>
            </div>

            {{-- ── Footer strip ── --}}
            <div style="background:#F8FAFC; border-top:1px solid #E2E8F0; padding:0.9375rem 2.5rem; text-align:center;">
                <p style="font-size:0.75rem; color:#64748B; font-weight:500; margin:0; font-family:'Inter',sans-serif; letter-spacing:0.03em;">
                    © {{ date('Y') }} <strong style="color:#0F172A;">RPITSSVR</strong> · All rights reserved · Electronic Document Management System
                </p>
            </div>
        </div>

        {{-- Help text --}}
        <p class="font-khmer-body" style="text-align:center; margin-top:1.25rem; font-size:0.9rem; color:rgba(255,255,255,0.85);">
            មានបញ្ហាចូលប្រព័ន្ធ?&nbsp;
            <span style="color:#F0C94A; font-weight:600;">ទំនាក់ទំនង IT Support</span>
        </p>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            lucide.createIcons();
        });
    </script>
</body>
</html>

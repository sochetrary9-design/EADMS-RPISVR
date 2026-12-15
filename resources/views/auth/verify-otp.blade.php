<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ផ្ទៀងផ្ទាត់លេខកូដ OTP តាមអ៊ីមែល – EADMS | RPITSSVR">
    <title>EADMS RPITSSVR — ប្រព័ន្ធគ្រប់គ្រងឯកសាររដ្ឋបាល</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Noto+Sans+Khmer:wght@300;400;500;600;700&family=Siemreap&family=Moul&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @font-face {
            font-family: 'Khmer OS Muol Light';
            src: url('{{ asset('fonts/KhmerOSmuollight.ttf') }}') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'Khmer OS Siemreap';
            src: url('{{ asset('fonts/KhmerOSsiemreap.ttf') }}') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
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
        .login-card {
            background: #FFFFFF;
            border: 1px solid rgba(201,162,39,0.18);
        }
        .gold-divider {
            background: linear-gradient(90deg, transparent, rgba(201,162,39,0.65), transparent);
            height: 1.5px;
        }
        .font-khmer-title {
            font-family: 'Khmer OS Muol Light', 'Moul', serif;
            font-weight: normal !important;
            font-synthesis-weight: none;
        }
        .font-khmer-body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif;
        }
        .otp-input {
            width: 100%;
            padding: 0.95rem 1.25rem;
            border: 2px solid #CBD5E1;
            border-radius: 0.75rem;
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: 0.45em;
            text-align: center;
            color: #0F172A;
            background-color: #F8FAFC;
            outline: none;
            font-family: 'Inter', monospace;
            transition: border-color 0.15s, box-shadow 0.15s, background-color 0.15s;
        }
        .otp-input:focus {
            border-color: #0D2137;
            background-color: #FFFFFF;
            box-shadow: 0 0 0 4px rgba(13,33,55,0.09);
        }
        .otp-input.is-error {
            border-color: #EF4444;
            box-shadow: 0 0 0 4px rgba(239,68,68,0.08);
        }
        .login-btn {
            width: 100%;
            padding: 0.95rem 1.5rem;
            background: linear-gradient(135deg, #0D2137 0%, #1A3A5C 100%);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 1.05rem;
            border-radius: 0.75rem;
            border: none;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .login-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(13,33,55,0.3);
        }
    </style>
</head>
<body class="min-h-screen login-bg pattern-overlay flex items-center justify-center p-4 py-8 relative overflow-hidden font-khmer-body">

    <div class="w-full relative z-10" style="max-width:34rem;">

        @if(session('success'))
            <div class="alert alert-success mb-5 font-khmer-body">
                <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="login-card rounded-2xl shadow-2xl overflow-hidden">

            {{-- ── Header ── --}}
            <div style="background:linear-gradient(160deg,#071525 0%,#0D2137 50%,#1A3A5C 100%); padding:2rem 2.25rem 1.75rem; text-align:center;">
                <div style="margin-bottom:1rem; display:inline-block;">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="RPITSSVR Official Logo"
                         style="width:84px; height:84px; object-fit:contain; display:block; filter:drop-shadow(0 4px 16px rgba(0,0,0,0.45));">
                </div>
                <h1 style="font-size:1.35rem; font-weight:800; color:#F0C94A; letter-spacing:0.1em; margin:0 0 0.5rem;">
                    RPITSSVR • EADMS
                </h1>
                <div class="gold-divider mx-auto" style="width:60%; margin-bottom:0.85rem;"></div>
                <p class="font-khmer-title" style="font-size:0.95rem; color:#F0C94A; margin:0;">
                    ផ្ទៀងផ្ទាត់សុវត្ថិភាព ២ ជំហាន (Email OTP)
                </p>
            </div>

            {{-- ── OTP Form Body ── --}}
            <div style="padding:2rem 2.25rem 2.25rem;">
                <h2 class="font-khmer-title font-bold" style="font-size:1.25rem; color:#0F172A; margin:0 0 0.5rem;">
                    {{ __('បញ្ចូលលេខកូដ OTP ៦ ខ្ទង់') }}
                </h2>
                <p class="font-khmer-body" style="font-size:0.92rem; color:#475569; line-height:1.65; margin:0 0 1.25rem;">
                    {{ __('ប្រព័ន្ធបានផ្ញើលេខកូដ ៦ ខ្ទង់ទៅកាន់អ៊ីមែល៖') }}
                    <span class="inline-block px-2 py-0.5 rounded bg-emerald-50 text-[#027658] font-bold font-mono text-xs border border-emerald-200">{{ $maskedEmail }}</span>
                    <span class="block text-xs text-slate-500 mt-1">{{ __('លេខកូដនេះមានសុពលភាពរយៈពេល ៥ នាទី។') }}</span>
                </p>

                @if ($errors->has('otp'))
                    <div class="alert alert-error mb-5 font-khmer-body" style="font-size:0.9rem;">
                        <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
                        {{ $errors->first('otp') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.otp.verify') }}" class="mb-4">
                    @csrf
                    <div class="mb-5">
                        <label for="otp" class="block text-sm font-bold text-slate-800 mb-2 font-khmer-body">
                            {{ __('លេខកូដផ្ទៀងផ្ទាត់ (6-Digit Code)') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="otp"
                               name="otp"
                               inputmode="numeric"
                               pattern="[0-9]{6}"
                               maxlength="6"
                               autocomplete="one-time-code"
                               autofocus
                               required
                               placeholder="••••••"
                               class="otp-input {{ $errors->has('otp') ? 'is-error' : '' }}">
                    </div>

                    <button type="submit" class="login-btn font-khmer-body inline-flex items-center justify-center gap-2">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                        <span>{{ __('ផ្ទៀងផ្ទាត់ និងចូលប្រព័ន្ធ') }}</span>
                    </button>
                </form>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-slate-200">
                    <form method="POST" action="{{ route('login.otp.resend') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#027658] hover:text-[#025c44] cursor-pointer bg-transparent border-0 p-0 font-khmer-body">
                            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                            {{ __('ផ្ញើលេខកូដម្តងទៀត') }}
                        </button>
                    </form>

                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800 no-underline font-khmer-body">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        {{ __('ត្រឡប់ទៅទំព័រចូលប្រព័ន្ធ') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

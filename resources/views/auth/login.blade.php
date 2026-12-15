<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ប្រព័ន្ធគ្រប់គ្រងឯកសាររដ្ឋបាលអេឡិចត្រូនិក RPITSSVR">
    <title>EADMS RPITSSVR — ប្រព័ន្ធគ្រប់គ្រងឯកសាររដ្ឋបាល</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    {{-- Google Fonts: Inter + Siemreap & Moul (cross-platform Khmer fallback) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Moul&family=Siemreap&family=Inter:wght@300;400;500;600;700;800&family=Noto+Sans+Khmer:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
        .angkor-fallback-bg {
            background:
                radial-gradient(circle at 24% 25%, rgba(227, 242, 253, 0.22) 0%, transparent 45%),
                radial-gradient(circle at 75% 80%, rgba(2, 118, 88, 0.45) 0%, transparent 52%),
                linear-gradient(135deg, #062E24 0%, #024938 42%, #0F172A 100%);
        }
        .font-khmer-title {
            font-family: 'Khmer OS Muol Light', 'Moul', serif !important;
            font-weight: normal !important;
            font-synthesis-weight: none;
        }
        .font-khmer-body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif !important;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
@php
    $loginBgPresets = $loginBgPresets ?? \App\Models\SystemSetting::loginBackgroundPresets();
    $systemLoginBg  = $systemLoginBg ?? $loginBgPresets['emerald_angkor'];
@endphp
<body class="min-h-screen relative overflow-x-hidden angkor-fallback-bg font-khmer-body text-slate-800 antialiased flex items-center"
      x-data="loginPageApp()"
      @keydown.escape.window="showSupportModal = false; showWallpaperMenu = false">

    {{-- ── Full-Viewport Dynamic Angkor Wat / Custom Background Image ── --}}
    <img id="login-bg-img"
         src="{{ $systemLoginBg['image_url'] ?? '' }}"
         alt=""
         aria-hidden="true"
         x-show="activeBgImage"
         :src="activeBgImage || ''"
         :class="activeObjectPosition"
         onerror="this.style.display='none'"
         @if(empty($systemLoginBg['image_url'])) style="display:none;" @endif
         class="fixed inset-0 w-full h-full object-cover {{ $systemLoginBg['object_position'] ?? 'object-[15%_center]' }} pointer-events-none select-none z-0 transition-opacity duration-300">

    {{-- ── Brand-Matched Gradient Scrim ── --}}
    <div id="login-bg-scrim"
         :class="activeScrimClass"
         class="fixed inset-0 {{ $systemLoginBg['scrim_class'] }} pointer-events-none z-0 transition-colors duration-300"></div>
    <div class="fixed inset-0 bg-gradient-to-r from-[#062E24]/45 via-transparent to-transparent pointer-events-none z-0"></div>

    {{-- Pre-paint localStorage wallpaper hydration to eliminate first-paint flash --}}
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('eadms_login_wallpaper');
                if (!saved) return;
                var parsed = JSON.parse(saved);
                var presets = @js($loginBgPresets);
                var imgEl = document.getElementById('login-bg-img');
                var scrimEl = document.getElementById('login-bg-scrim');
                if (!imgEl || !scrimEl) return;

                if (parsed && parsed.type === 'custom' && parsed.dataUrl) {
                    imgEl.src = parsed.dataUrl;
                    imgEl.style.display = 'block';
                    imgEl.className = 'fixed inset-0 w-full h-full object-cover object-center pointer-events-none select-none z-0 transition-opacity duration-300';
                    scrimEl.className = 'fixed inset-0 bg-gradient-to-br from-[#062E24]/75 via-[#024938]/55 to-[#0F172A]/75 pointer-events-none z-0 transition-colors duration-300';
                } else if (parsed && parsed.type === 'preset' && parsed.key === 'rpitssvr_brand' && presets[parsed.key]) {
                    var p = presets[parsed.key];
                    imgEl.removeAttribute('src');
                    imgEl.style.display = 'none';
                    scrimEl.className = 'fixed inset-0 ' + p.scrim_class + ' pointer-events-none z-0 transition-colors duration-300';
                }
            } catch (e) {}
        })();
    </script>

    {{-- ── Subtle Khmer Kbach Architectural Motif Accent ── --}}
    <svg aria-hidden="true"
         class="fixed bottom-0 left-0 w-full h-16 opacity-15 pointer-events-none z-0 text-[#E3F2FD]"
         preserveAspectRatio="none"
         viewBox="0 0 1200 64"
         fill="none">
        <defs>
            <pattern id="khmer-kbach-trim" width="48" height="48" patternUnits="userSpaceOnUse">
                <path d="M24 4 L34 18 L24 32 L14 18 Z" stroke="currentColor" stroke-width="1.1"/>
                <path d="M24 10 L29 18 L24 26 L19 18 Z" stroke="currentColor" stroke-width="0.9"/>
                <path d="M0 36 Q12 24 24 36 Q36 24 48 36" stroke="currentColor" stroke-width="1.1"/>
                <circle cx="24" cy="18" r="1.8" fill="currentColor"/>
            </pattern>
        </defs>
        <rect x="0" y="16" width="1200" height="48" fill="url(#khmer-kbach-trim)" />
    </svg>

    {{-- ══════════ SPLIT-OVERLAY CONTAINER ══════════ --}}
    <main class="relative z-10 w-full max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-10 xl:px-16 py-8 lg:py-10 flex items-center justify-center lg:justify-between gap-10 xl:gap-16 min-h-screen">

        {{-- ── LEFT SIDE: Institute Branding & Editorial Hero (Hidden on Mobile) ── --}}
        <section class="hidden lg:flex flex-col justify-between flex-1 min-w-0 max-w-2xl min-h-[calc(100vh-5rem)] py-4 text-white">

            {{-- Top-Left Brand Header --}}
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/logo.png') }}"
                     alt="RPITSSVR Official Logo"
                     class="w-16 h-16 xl:w-[70px] xl:h-[70px] object-contain bg-transparent drop-shadow-[0_4px_12px_rgba(0,0,0,0.45)] shrink-0">
                <div class="min-w-0">
                    <p class="font-khmer-title text-lg xl:text-[20px] text-[#F0C94A] leading-snug drop-shadow-sm whitespace-nowrap m-0">
                        វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង
                    </p>
                    <p class="text-[11px] xl:text-xs font-semibold tracking-wide uppercase text-emerald-100/95 mt-1 mb-0 whitespace-nowrap font-sans">
                        RPITSSVR · REGIONAL POLYTECHNIC INSTITUTE OF TECHO SEN SVAY RIENG
                    </p>
                </div>
            </div>

            {{-- Center-Left Editorial Hero Headline --}}
            <div class="my-auto py-8">
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white/12 backdrop-blur-md border border-white/20 text-sm font-semibold text-white/95 mb-6 shadow-sm">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
                    <span>{{ __('ប្រព័ន្ធដំណើរការធម្មតា') }}</span>
                    <span class="text-white/40">·</span>
                    <span class="font-mono text-[#F0C94A]">EADMS v1.0</span>
                </div>

                @if(app()->getLocale() === 'km')
                    <h1 class="font-khmer-title text-3xl xl:text-[42px] text-white leading-[1.52] drop-shadow-lg m-0">
                        រដ្ឋបាលឌីជីថល ទំនើប រហ័ស និងមានភាពងាយស្រួល
                    </h1>
                @else
                    <h1 class="text-4xl xl:text-[46px] font-extrabold tracking-tight text-white leading-[1.18] drop-shadow-lg m-0">
                        Modern Digital Administration, Fast &amp; Easy to Use
                    </h1>
                @endif

                <div class="w-28 h-1 rounded-full bg-gradient-to-r from-[#F0C94A] via-amber-300 to-emerald-400 my-6"></div>

                <p class="text-lg sm:text-xl text-emerald-50/95 font-medium leading-relaxed max-w-xl drop-shadow m-0">
                    {{ __('ប្រព័ន្ធគ្រប់គ្រងឯកសាររដ្ឋបាលអេឡិចត្រូនិក (EADMS)') }}
                </p>
            </div>

            {{-- Bottom-Left Editorial Footer --}}
            <div class="flex items-center gap-3 text-sm text-white/90 font-medium">
                <span class="inline-block w-8 h-px bg-[#F0C94A]/80"></span>
                <span class="font-sans">© {{ date('Y') }} RPITSSVR · Electronic Administrative Document Management System</span>
            </div>
        </section>

        {{-- ── RIGHT SIDE: Floating Soft-Warm Textured Login Card ── --}}
        <section class="w-full max-w-[560px] shrink-0 animate-fade-in-up">
            <div class="relative overflow-hidden w-full rounded-[32px] bg-[#FAF9F6]/95 backdrop-blur-md border border-white/80 shadow-[0_25px_60px_-15px_rgba(0,0,0,0.5)]">

                {{-- Top Gradient Accent Bar --}}
                <div class="h-2 w-full bg-gradient-to-r from-[#027658] via-[#059669] to-[#D97706]"></div>

                {{-- Subtle Corner Khmer Geometric/Floral Watermark Patterns --}}
                <svg aria-hidden="true"
                     class="pointer-events-none select-none absolute top-4 right-4 w-28 h-28 text-[#027658] opacity-[0.045]"
                     viewBox="0 0 120 120"
                     fill="none">
                    <path d="M60 10 L76 38 L108 42 L84 64 L90 96 L60 80 L30 96 L36 64 L12 42 L44 38 Z" stroke="currentColor" stroke-width="2"/>
                    <circle cx="60" cy="56" r="22" stroke="currentColor" stroke-width="1.5"/>
                    <circle cx="60" cy="56" r="9" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M60 22 V90 M26 56 H94" stroke="currentColor" stroke-width="1.2"/>
                </svg>
                <svg aria-hidden="true"
                     class="pointer-events-none select-none absolute bottom-10 left-3 w-24 h-24 text-[#D97706] opacity-[0.045]"
                     viewBox="0 0 100 100"
                     fill="none">
                    <path d="M50 8 L64 34 L92 50 L64 66 L50 92 L36 66 L8 50 L36 34 Z" stroke="currentColor" stroke-width="2"/>
                    <path d="M50 22 L58 42 L78 50 L58 58 L50 78 L42 58 L22 50 L42 42 Z" stroke="currentColor" stroke-width="1.5"/>
                </svg>

                <div class="relative z-10 p-10 sm:p-14">
                    {{-- Top Card Row: Compact Mobile Branding + KH/EN Switcher --}}
                    <div class="flex items-center justify-between gap-3 mb-7">
                        <div class="flex items-center gap-2.5 lg:hidden">
                            <img src="{{ asset('images/logo.png') }}"
                                 alt="RPITSSVR"
                                 class="w-9 h-9 object-contain bg-transparent shrink-0">
                            <span class="font-bold text-sm text-[#027658] tracking-wide font-sans">RPITSSVR · EADMS</span>
                        </div>

                        <div class="hidden lg:flex items-center gap-2 text-sm font-semibold text-[#027658] font-sans">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#027658]"></span>
                            <span>RPITSSVR · EADMS</span>
                        </div>

                        <div class="inline-flex items-center p-0.5 rounded-full bg-white border border-slate-200/90 shadow-2xs text-sm font-bold">
                            <a href="{{ route('lang.switch', 'km') }}"
                               class="px-3.5 py-1.5 rounded-full transition no-underline {{ app()->getLocale() === 'km' ? 'bg-[#027658] text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                                KH
                            </a>
                            <a href="{{ route('lang.switch', 'en') }}"
                               class="px-3.5 py-1.5 rounded-full transition no-underline {{ app()->getLocale() === 'en' ? 'bg-[#027658] text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                                EN
                            </a>
                        </div>
                    </div>

                    {{-- Mobile Institute Title --}}
                    <div class="lg:hidden text-center mb-4">
                        <p class="font-khmer-title text-xs text-[#027658] leading-relaxed m-0">
                            វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង
                        </p>
                    </div>

                    {{-- Centered Shield-Document Emblem + Card Heading --}}
                    <div class="text-center mb-8">
                        <div class="mx-auto mb-5 w-16 h-16 rounded-2xl bg-gradient-to-br from-[#027658] via-[#047857] to-[#064E3B] text-white shadow-lg shadow-[#027658]/25 ring-4 ring-[#027658]/10 flex items-center justify-center relative">
                            <i data-lucide="shield-check" class="w-8 h-8 text-[#F0C94A]"></i>
                        </div>

                        <h2 class="{{ app()->getLocale() === 'km' ? 'font-khmer-title text-3xl sm:text-[36px]' : 'text-3xl sm:text-[36px] font-extrabold tracking-tight' }} text-[#172554] leading-snug mb-2.5">
                            {{ app()->getLocale() === 'km' ? __('ចូលប្រព័ន្ធ') : __('Log in to your account') }}
                        </h2>
                        <p class="text-[16.5px] text-slate-600 leading-relaxed m-0">
                            {{ __('សូមបញ្ចូល Username ឬ អ៊ីមែល និង លេខសម្ងាត់របស់អ្នក') }}
                        </p>
                    </div>

                    {{-- Flash Success (e.g., Logout) --}}
                    @if(session('success'))
                        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-2.5">
                            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    {{-- Validation Errors --}}
                    @if ($errors->has('login'))
                        <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium flex items-start gap-2.5">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
                            <span>{{ $errors->first('login') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}" id="login-form" class="space-y-6" @submit="submitting = true">
                        @csrf

                        {{-- Username / Email --}}
                        <div>
                            <label for="login" class="block text-[18px] font-semibold text-slate-800 mb-2.5">
                                {{ __('Username ឬ អ៊ីមែល') }} <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center">
                                    <span class="bg-[#027658]/10 text-[#027658] rounded-lg p-2 inline-flex items-center justify-center">
                                        <i data-lucide="mail" class="w-5 h-5"></i>
                                    </span>
                                </span>
                                <input type="text"
                                       id="login"
                                       name="login"
                                       value="{{ old('login') }}"
                                       autocomplete="username"
                                       autofocus
                                       required
                                       placeholder="admin  {{ __('ឬ') }}  admin@rpitssvr.edu.kh"
                                       class="w-full pl-14 pr-4 py-4 rounded-xl border bg-white text-slate-900 text-[18px] shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#027658]/20 focus:border-[#027658] transition {{ $errors->has('login') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300' }}">
                            </div>
                        </div>

                        {{-- Password --}}
                        <div>
                            <label for="password" class="block text-[18px] font-semibold text-slate-800 mb-2.5">
                                {{ __('លេខសម្ងាត់') }} <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center">
                                    <span class="bg-[#027658]/10 text-[#027658] rounded-lg p-2 inline-flex items-center justify-center">
                                        <i data-lucide="lock" class="w-5 h-5"></i>
                                    </span>
                                </span>
                                <input :type="showPwd ? 'text' : 'password'"
                                       id="password"
                                       name="password"
                                       autocomplete="current-password"
                                       required
                                       placeholder="••••••••••••"
                                       class="w-full pl-14 pr-12 py-4 rounded-xl border bg-white text-slate-900 text-[18px] shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#027658]/20 focus:border-[#027658] transition {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300' }}">

                                <button type="button"
                                        @click="showPwd = !showPwd"
                                        :aria-label="showPwd ? 'Hide password' : 'Show password'"
                                        class="absolute inset-y-0 right-4 flex items-center text-slate-400 hover:text-[#027658] bg-transparent border-0 p-1 cursor-pointer transition">
                                    <i x-show="!showPwd" data-lucide="eye" class="w-5 h-5"></i>
                                    <i x-show="showPwd" x-cloak data-lucide="eye-off" class="w-5 h-5"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-sm text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Remember Me & Forgot Password --}}
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-0.5">
                            <label class="inline-flex items-center gap-2.5 cursor-pointer text-[16px] font-medium text-slate-700 select-none">
                                <input type="checkbox"
                                       name="remember"
                                       id="remember"
                                       {{ old('remember') ? 'checked' : '' }}
                                       class="w-4.5 h-4.5 rounded border-slate-300 accent-[#027658] cursor-pointer">
                                <span>{{ __('រក្សាទុកការចូល') }}</span>
                            </label>

                            <button type="button"
                                    @click="showForgotTip = !showForgotTip"
                                    class="text-[16px] font-semibold text-[#027658] hover:text-[#015e46] hover:underline bg-transparent border-0 p-0 cursor-pointer transition">
                                {{ __('ភ្លេចលេខសម្ងាត់?') }}
                            </button>
                        </div>

                        {{-- Inline Forgot Password Notice --}}
                        <div x-show="showForgotTip"
                             x-cloak
                             x-transition
                             class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-950 text-sm leading-relaxed flex items-start gap-2.5">
                            <i data-lucide="info" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5"></i>
                            <span>{{ __('សូមទំនាក់ទំនងការិយាល័យរដ្ឋបាល និងព័ត៌មានវិទ្យា (IT) នៃវិទ្យាស្ថាន RPITSSVR ដើម្បីកំណត់លេខសម្ងាត់ថ្មីឡើងវិញ។') }}</span>
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit"
                                id="login-submit-btn"
                                :disabled="submitting"
                                :class="submitting ? 'opacity-80 cursor-wait' : 'hover:from-[#015e46] hover:to-[#027658] hover:-translate-y-0.5 hover:shadow-xl'"
                                class="w-full py-4 px-6 rounded-xl bg-gradient-to-r from-[#027658] to-[#046c4e] text-white font-bold text-[18px] shadow-lg shadow-[#027658]/25 transition-all inline-flex items-center justify-center gap-2.5 cursor-pointer border-0">
                            <template x-if="!submitting">
                                <span class="inline-flex items-center gap-2">
                                    <i data-lucide="log-in" class="w-5 h-5"></i>
                                    <span>{{ __('ចូលប្រព័ន្ធ') }}</span>
                                </span>
                            </template>
                            <template x-if="submitting">
                                <span class="inline-flex items-center gap-2">
                                    <svg class="animate-spin w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>
                                    <span>{{ __('កំពុងចូលប្រព័ន្ធ...') }}</span>
                                </span>
                            </template>
                        </button>
                    </form>

                    {{-- Support Footer & Security Trust Strip --}}
                    <div class="mt-7 pt-6 border-t border-slate-200/80 text-center space-y-3">
                        <p class="text-[15px] text-slate-600 font-medium m-0">
                            {{ __('មានបញ្ហាចូលប្រព័ន្ធ?') }}&nbsp;
                            <button type="button"
                                    @click="showSupportModal = true"
                                    class="text-[#027658] font-semibold hover:text-[#015e46] hover:underline bg-transparent border-0 p-0 cursor-pointer transition">
                                {{ __('ទំនាក់ទំនង IT Support') }}
                            </button>
                        </p>
                        <div class="inline-flex items-center justify-center gap-1.5 px-4 py-1.5 rounded-full bg-emerald-50/90 border border-emerald-200/70 text-[15px] font-medium text-[#027658]">
                            <span>🔒</span>
                            <span>{{ __('ប្រព័ន្ធការពារសុវត្ថិភាពទិន្នន័យផ្ទៃក្នុង · RPITSSVR') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- ── Administration & IT Support Modal ── --}}
    <div x-show="showSupportModal"
         x-cloak
         x-transition.opacity
         @click.self="showSupportModal = false"
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/55 backdrop-blur-xs p-4">
        <div x-show="showSupportModal"
             x-transition
             class="w-full max-w-md rounded-2xl bg-white border border-slate-200 shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-[#027658] to-[#064E3B] px-5 py-4 flex items-center justify-between text-white">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="life-buoy" class="w-5 h-5 text-[#F0C94A]"></i>
                    <h3 class="font-khmer-title text-sm sm:text-base m-0 text-white">
                        {{ __('ជំនួយការចូលប្រព័ន្ធ និងកំណត់លេខសម្ងាត់') }}
                    </h3>
                </div>
                <button type="button"
                        @click="showSupportModal = false"
                        class="text-white/80 hover:text-white bg-transparent border-0 p-1 cursor-pointer transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-5 sm:p-6">
                <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200 text-slate-800 text-sm leading-relaxed flex items-start gap-3">
                    <i data-lucide="building-2" class="w-5 h-5 text-[#027658] shrink-0 mt-0.5"></i>
                    <div>
                        <p class="font-bold text-[#172554] mb-1">
                            {{ __('ការិយាល័យរដ្ឋបាល និងព័ត៌មានវិទ្យា (RPITSSVR)') }}
                        </p>
                        <p class="text-slate-700 m-0">
                            {{ __('សូមទំនាក់ទំនងការិយាល័យរដ្ឋបាល និងព័ត៌មានវិទ្យា (IT) នៃវិទ្យាស្ថាន RPITSSVR ដើម្បីកំណត់លេខសម្ងាត់ថ្មីឡើងវិញ។') }}
                        </p>
                    </div>
                </div>

                <div class="mt-5 flex justify-end">
                    <button type="button"
                            @click="showSupportModal = false"
                            class="px-4 py-2 rounded-xl bg-[#027658] hover:bg-[#015e46] text-white text-sm font-semibold border-0 cursor-pointer transition">
                        {{ __('យល់ព្រម') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Floating Personal Wallpaper Picker (Bottom-Right) ── --}}
    <div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-30 flex flex-col items-end"
         @click.outside="showWallpaperMenu = false">

        {{-- Compact Popover --}}
        <div x-show="showWallpaperMenu"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-2 scale-95"
             class="mb-2.5 w-80 sm:w-[340px] rounded-2xl bg-white/95 backdrop-blur-md shadow-2xl border border-slate-200/90 p-4 text-slate-800">

            <div class="flex items-center justify-between gap-2 mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-[#027658]/10 text-[#027658] flex items-center justify-center">
                        <i data-lucide="image" class="w-4 h-4"></i>
                    </span>
                    <span class="text-sm font-bold text-[#172554]">{{ __('ជ្រើសរើសផ្ទៃខាងក្រោយ') }}</span>
                </div>
                <button type="button"
                        @click="showWallpaperMenu = false"
                        class="text-slate-400 hover:text-slate-700 bg-transparent border-0 p-1 cursor-pointer transition">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="space-y-2.5 mb-3">
                {{-- 1. RPITSSVR Brand Gradient --}}
                @php($brandPreset = $loginBgPresets['rpitssvr_brand'])
                <button type="button"
                        @click="personalMode === 'preset' && personalPreset === 'rpitssvr_brand' ? resetPersonalWallpaper() : selectPreset('rpitssvr_brand')"
                        :class="personalMode === 'preset' && personalPreset === 'rpitssvr_brand' ? 'border-[#027658] bg-emerald-50/75 text-[#027658] ring-1 ring-[#027658]/30' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'"
                        class="w-full p-2.5 rounded-xl border text-xs sm:text-sm font-semibold flex items-center justify-between gap-3 cursor-pointer transition text-left">
                    <span class="inline-flex items-center gap-3 min-w-0">
                        <span class="w-11 h-8 rounded-lg border border-slate-200 shrink-0" style="{{ $brandPreset['preview_bg'] }}"></span>
                        <span class="truncate">{{ app()->getLocale() === 'en' ? $brandPreset['label_en'] : $brandPreset['label_km'] }}</span>
                    </span>
                    <i x-show="personalMode === 'preset' && personalPreset === 'rpitssvr_brand'" x-cloak data-lucide="check-circle-2" class="w-4 h-4 text-[#027658] shrink-0"></i>
                </button>
            </div>

            {{-- 2. Upload Personal Photo --}}
            <label :class="personalMode === 'custom' ? 'border-[#027658] bg-emerald-50/70 text-[#027658]' : 'border-slate-300 bg-slate-50 text-slate-700 hover:bg-slate-100'"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-dashed text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 cursor-pointer transition">
                <i data-lucide="upload" class="w-4 h-4"></i>
                <span>{{ __('ផ្ទុកឡើងរូបភាពផ្ទាល់ខ្លួន') }}</span>
                <input type="file"
                       accept="image/jpeg,image/png,image/webp"
                       @change="uploadPersonalWallpaper($event)"
                       class="hidden">
            </label>

            <p x-show="wallpaperError" x-cloak x-text="wallpaperError" class="text-[11px] text-rose-600 font-medium mt-2 mb-0"></p>
            <p class="text-[11px] text-slate-500 mt-2 mb-0 text-center">
                {{ __('រក្សាទុកសម្រាប់តែកម្មវិធីរុករករបស់អ្នកប៉ុណ្ណោះ') }}
            </p>
        </div>

        {{-- Floating Pill Button --}}
        <button type="button"
                @click="showWallpaperMenu = !showWallpaperMenu"
                id="wallpaper-picker-btn"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-slate-900/75 hover:bg-slate-900/90 backdrop-blur-md text-white border border-white/25 shadow-xl text-xs sm:text-sm font-semibold cursor-pointer transition">
            <i data-lucide="image" class="w-4 h-4 text-[#F0C94A]"></i>
            <span>{{ __('ប្តូរផ្ទៃខាងក្រោយ') }}</span>
        </button>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        function loginPageApp() {
            const presets = @js($loginBgPresets);
            const systemBg = @js($systemLoginBg);

            return {
                showPwd: false,
                showForgotTip: false,
                showSupportModal: false,
                showWallpaperMenu: false,
                submitting: false,
                personalMode: 'system',
                personalPreset: 'emerald_angkor',
                personalDataUrl: '',
                wallpaperError: '',

                init() {
                    try {
                        const saved = localStorage.getItem('eadms_login_wallpaper');
                        if (saved) {
                            const parsed = JSON.parse(saved);
                            if (parsed && parsed.type === 'custom' && parsed.dataUrl) {
                                this.personalMode = 'custom';
                                this.personalDataUrl = parsed.dataUrl;
                            } else if (parsed && parsed.type === 'preset' && parsed.key === 'rpitssvr_brand' && presets[parsed.key]) {
                                this.personalMode = 'preset';
                                this.personalPreset = parsed.key;
                            } else {
                                this.personalMode = 'system';
                            }
                        }
                    } catch (e) {}
                },

                get activeBgImage() {
                    if (this.personalMode === 'custom' && this.personalDataUrl) {
                        return this.personalDataUrl;
                    }
                    if (this.personalMode === 'preset' && presets[this.personalPreset]) {
                        return presets[this.personalPreset].image_url || '';
                    }
                    return systemBg.image_url || '';
                },

                get activeScrimClass() {
                    if (this.personalMode === 'custom') {
                        return 'bg-gradient-to-br from-[#062E24]/75 via-[#024938]/55 to-[#0F172A]/75';
                    }
                    if (this.personalMode === 'preset' && presets[this.personalPreset]) {
                        return presets[this.personalPreset].scrim_class;
                    }
                    return systemBg.scrim_class;
                },

                get activeObjectPosition() {
                    if (this.personalMode === 'custom') {
                        return 'object-center';
                    }
                    if (this.personalMode === 'preset' && presets[this.personalPreset]) {
                        return presets[this.personalPreset].object_position;
                    }
                    return systemBg.object_position || 'object-center';
                },

                selectPreset(key) {
                    if (key !== 'rpitssvr_brand' || !presets[key]) {
                        this.resetPersonalWallpaper();
                        return;
                    }
                    this.wallpaperError = '';
                    this.personalMode = 'preset';
                    this.personalPreset = key;
                    this.personalDataUrl = '';
                    try {
                        localStorage.setItem('eadms_login_wallpaper', JSON.stringify({ type: 'preset', key }));
                    } catch (e) {}
                },

                resetPersonalWallpaper() {
                    this.wallpaperError = '';
                    this.personalMode = 'system';
                    this.personalDataUrl = '';
                    try {
                        localStorage.removeItem('eadms_login_wallpaper');
                    } catch (e) {}
                },

                uploadPersonalWallpaper(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.wallpaperError = '';

                    if (!file.type || !file.type.startsWith('image/')) {
                        this.wallpaperError = @js(__('សូមជ្រើសរើសឯកសាររូបភាព (JPG, PNG, WEBP)។'));
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const img = new Image();
                        img.onload = () => {
                            const maxWidth = 1920;
                            let w = img.width;
                            let h = img.height;
                            if (w > maxWidth) {
                                h = Math.round((h * maxWidth) / w);
                                w = maxWidth;
                            }
                            const canvas = document.createElement('canvas');
                            canvas.width = w;
                            canvas.height = h;
                            const ctx = canvas.getContext('2d');
                            ctx.drawImage(img, 0, 0, w, h);

                            let dataUrl = canvas.toDataURL('image/jpeg', 0.84);
                            if (dataUrl.length > 3500000) {
                                dataUrl = canvas.toDataURL('image/jpeg', 0.68);
                            }

                            try {
                                localStorage.setItem('eadms_login_wallpaper', JSON.stringify({
                                    type: 'custom',
                                    dataUrl: dataUrl
                                }));
                                this.personalDataUrl = dataUrl;
                                this.personalMode = 'custom';
                            } catch (err) {
                                this.wallpaperError = @js(__('រូបភាពមានទំហំធំពេកសម្រាប់រក្សាទុកក្នុងកម្មវិធីរុករក។'));
                            }
                        };
                        img.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                    event.target.value = '';
                }
            };
        }

        document.addEventListener("DOMContentLoaded", function () {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
</body>
</html>

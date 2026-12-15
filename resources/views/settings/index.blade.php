@extends('layouts.admin')

@section('title', __('Settings'))
@section('page-title', __('Settings'))
@section('breadcrumb', 'EADMS / ' . __('Settings'))

@section('content')
<div x-data="settingsApp()" class="settings-container cursor-pointer">

    <div style="display:flex; flex-direction:column; gap:1.5rem; max-width:1120px; width:100%; margin:0 auto;">

        {{-- ── Settings Header ── --}}
        <x-page-header :title="__('System Settings')" :subtitle="__('Manage your account, security, appearance, and notifications.')">
            <x-slot:actions>
                <span @click="goBack()"
                      class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium font-khmer bg-white/80 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 border border-slate-200/80 dark:border-slate-700 hover:text-slate-700 dark:hover:text-slate-200 transition cursor-pointer select-none">
                    <i data-lucide="mouse-pointer-click" class="w-3.5 h-3.5 text-[#027658] dark:text-emerald-400"></i>
                    {{ __('ចុចលើផ្ទៃទំនេរខាងក្រៅដើម្បីត្រឡប់ក្រោយ') }}
                </span>
            </x-slot:actions>
        </x-page-header>

        <div class="settings-layout">

            {{-- ── Left Column: Vertical Tabs (270px on desktop, 100% stacked < 992px) ── --}}
            <aside class="settings-sidebar">
                <nav class="settings-nav-card">
                    <button type="button" @click="activeTab = 'appearance'" :class="activeTab === 'appearance' ? 'active-tab' : 'inactive-tab'" class="tab-btn">
                        <span class="tab-icon" :class="activeTab === 'appearance' ? 'tab-icon-active-indigo' : 'tab-icon-idle'">
                            <i data-lucide="palette" class="w-4 h-4"></i>
                        </span>
                        <span class="tab-label">{{ __('Appearance & Theme') }}</span>
                    </button>

                    <button type="button" @click="activeTab = 'security'" :class="activeTab === 'security' ? 'active-tab' : 'inactive-tab'" class="tab-btn">
                        <span class="tab-icon" :class="activeTab === 'security' ? 'tab-icon-active-emerald' : 'tab-icon-idle'">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                        </span>
                        <span class="tab-label">{{ __('Account & Security') }}</span>
                    </button>

                    <button type="button" @click="activeTab = 'notifications'" :class="activeTab === 'notifications' ? 'active-tab' : 'inactive-tab'" class="tab-btn">
                        <span class="tab-icon" :class="activeTab === 'notifications' ? 'tab-icon-active-amber' : 'tab-icon-idle'">
                            <i data-lucide="bell" class="w-4 h-4"></i>
                        </span>
                        <span class="tab-label">{{ __('Notifications') }}</span>
                    </button>

                    <button type="button" @click="activeTab = 'language'" :class="activeTab === 'language' ? 'active-tab' : 'inactive-tab'" class="tab-btn">
                        <span class="tab-icon" :class="activeTab === 'language' ? 'tab-icon-active-sky' : 'tab-icon-idle'">
                            <i data-lucide="globe" class="w-4 h-4"></i>
                        </span>
                        <span class="tab-label">{{ __('Language & Time') }}</span>
                    </button>
                </nav>
            </aside>

            {{-- ── Right Column: Active Tab Content ── --}}
            <div class="settings-content">

                {{-- TAB: Appearance --}}
                <div x-show="activeTab === 'appearance'"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0">

                    <h3 class="settings-heading">{{ __('Appearance & Theme') }}</h3>
                    <p class="settings-subtext">{{ __('Customize the system theme to your preference (Light / Dark Mode).') }}</p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                        {{-- Light Mode --}}
                        <button type="button" @click="setTheme('light')"
                                class="theme-card"
                                :class="currentTheme === 'light' ? 'theme-card-active' : 'theme-card-idle'">
                            <div class="w-full h-24 bg-slate-100 rounded-lg border border-slate-200 overflow-hidden relative">
                                <div class="absolute top-0 left-0 w-full h-4 bg-white border-b border-slate-200"></div>
                                <div class="absolute top-4 left-0 w-1/4 h-full bg-slate-200 border-r border-slate-300"></div>
                            </div>
                            <div class="theme-card-footer">
                                <input type="radio" name="theme" value="light" :checked="currentTheme === 'light'" class="w-4 h-4 text-teal-600 pointer-events-none shrink-0" tabindex="-1">
                                <i data-lucide="sun" class="w-4 h-4 text-amber-500 shrink-0"></i>
                                <span class="theme-card-label">{{ __('Light') }}</span>
                            </div>
                        </button>

                        {{-- Dark Mode --}}
                        <button type="button" @click="setTheme('dark')"
                                class="theme-card"
                                :class="currentTheme === 'dark' ? 'theme-card-active' : 'theme-card-idle'">
                            <div class="w-full h-24 bg-slate-900 rounded-lg border border-slate-700 overflow-hidden relative">
                                <div class="absolute top-0 left-0 w-full h-4 bg-slate-800 border-b border-slate-700"></div>
                                <div class="absolute top-4 left-0 w-1/4 h-full bg-slate-800 border-r border-slate-700"></div>
                            </div>
                            <div class="theme-card-footer">
                                <input type="radio" name="theme" value="dark" :checked="currentTheme === 'dark'" class="w-4 h-4 text-teal-600 pointer-events-none shrink-0" tabindex="-1">
                                <i data-lucide="moon" class="w-4 h-4 text-indigo-400 shrink-0"></i>
                                <span class="theme-card-label">{{ __('Dark') }}</span>
                            </div>
                        </button>

                        {{-- System Default --}}
                        <button type="button" @click="setTheme('system')"
                                class="theme-card"
                                :class="currentTheme === 'system' ? 'theme-card-active' : 'theme-card-idle'">
                            <div class="w-full h-24 rounded-lg border border-slate-300 dark:border-slate-600 overflow-hidden relative">
                                <div class="absolute inset-0 flex">
                                    <div class="w-1/2 h-full bg-slate-100 relative overflow-hidden">
                                        <div class="absolute top-0 left-0 w-full h-4 bg-white border-b border-slate-200"></div>
                                        <div class="absolute top-4 left-0 w-1/2 h-full bg-slate-200 border-r border-slate-300"></div>
                                    </div>
                                    <div class="w-1/2 h-full bg-slate-900 relative overflow-hidden border-l border-slate-300 dark:border-slate-700">
                                        <div class="absolute top-0 left-0 w-full h-4 bg-slate-800 border-b border-slate-700"></div>
                                        <div class="absolute top-4 left-0 w-1/2 h-full bg-slate-800 border-r border-slate-700"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="theme-card-footer">
                                <input type="radio" name="theme" value="system" :checked="currentTheme === 'system'" class="w-4 h-4 text-teal-600 pointer-events-none shrink-0" tabindex="-1">
                                <i data-lucide="monitor" class="w-4 h-4 text-slate-500 dark:text-slate-300 shrink-0"></i>
                                <span class="theme-card-label">{{ __('Auto (System)') }}</span>
                            </div>
                        </button>

                    </div>

                    {{-- Text Size Accessibility Slider --}}
                    <div class="mt-8 border-t border-slate-200 dark:border-slate-700 pt-7">
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-1.5">
                            <div class="flex items-center gap-2.5">
                                <h3 class="settings-heading" style="margin:0;">{{ __('Text Size') }}</h3>
                                <span class="text-size-badge" x-text="textSize + '%'">100%</span>
                            </div>
                            <button type="button"
                                    @click="resetTextSize()"
                                    :disabled="Number(textSize) === 100"
                                    class="reset-scale-btn">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                <span>{{ __('Reset to 100%') }}</span>
                            </button>
                        </div>
                        <p class="settings-subtext" style="margin-bottom:1.25rem;">{{ __('Adjust the font size across the entire application.') }}</p>

                        <div class="text-size-box">
                            <input type="range"
                                   id="textSizeSlider"
                                   min="80"
                                   max="150"
                                   step="5"
                                   x-model.number="textSize"
                                   @input="setTextSize($event.target.value)"
                                   class="w-full h-2 bg-slate-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-teal-600">
                            <div class="flex justify-between text-xs font-semibold text-slate-600 dark:text-slate-400 mt-1 font-inter">
                                <span>80%</span>
                                <span>100% ({{ __('Default') }})</span>
                                <span>150%</span>
                            </div>
                        </div>
                    </div>

                    {{-- Inner Workspace Background Customizer (Per-User localStorage) --}}
                    <div class="mt-8 border-t border-slate-200 dark:border-slate-700 pt-7">
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-1.5">
                            <h3 class="settings-heading" style="margin:0;">{{ __('ផ្ទៃខាងក្រោយផ្នែកខាងក្នុងប្រព័ន្ធ (Inner Workspace Background)') }}</h3>
                            <button type="button"
                                    @click="resetWorkspaceBg()"
                                    :disabled="workspacePreset === 'sky'"
                                    class="reset-scale-btn cursor-pointer">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                <span>{{ __('ត្រឡប់ទៅលំនាំដើម') }}</span>
                            </button>
                        </div>
                        <p class="settings-subtext" style="margin-bottom:1.25rem;">
                            {{ __('ប្តូរពណ៌ ឬ រូបភាពផ្ទៃខាងក្រោយនៃផ្ទាំងការងារប្រចាំថ្ងៃរបស់អ្នក (រក្សាទុកក្នុងកម្មវិធីរុករកផ្ទាល់ខ្លួន)។') }}
                        </p>

                        {{-- 2 Core Presets --}}
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            {{-- 1. Default Soft Sky --}}
                            <button type="button"
                                    @click="setWorkspacePreset('sky')"
                                    class="theme-card text-left overflow-hidden min-w-0 !p-3.5 sm:!p-4 !gap-3"
                                    :class="workspacePreset === 'sky' ? 'theme-card-active' : 'theme-card-idle'">
                                <div class="w-full h-20 rounded-lg border border-sky-200 overflow-hidden relative" style="background:#E3F2FD;">
                                    <div class="absolute inset-x-3 top-3 h-3 rounded bg-white/95 shadow-2xs"></div>
                                    <div class="absolute inset-x-3 top-8 bottom-3 rounded bg-white/95 shadow-2xs"></div>
                                </div>
                                <div class="w-full flex items-start gap-2 min-w-0">
                                    <input type="radio" name="workspace_bg_preset" value="sky" :checked="workspacePreset === 'sky'" class="w-4 h-4 mt-0.5 text-teal-600 pointer-events-none shrink-0" tabindex="-1">
                                    <div class="min-w-0 flex-1 overflow-hidden">
                                        <p class="text-[13px] font-semibold text-slate-800 dark:text-slate-100 leading-snug m-0 break-words">
                                            {{ __('លំនាំដើម') }}
                                        </p>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-tight mt-0.5 mb-0 font-sans break-words">
                                            #E3F2FD · Soft Sky
                                        </p>
                                    </div>
                                </div>
                            </button>

                            {{-- 2. Soft Mint --}}
                            <button type="button"
                                    @click="setWorkspacePreset('mint')"
                                    class="theme-card text-left overflow-hidden min-w-0 !p-3.5 sm:!p-4 !gap-3"
                                    :class="workspacePreset === 'mint' ? 'theme-card-active' : 'theme-card-idle'">
                                <div class="w-full h-20 rounded-lg border border-emerald-200 overflow-hidden relative" style="background:#ECFDF5;">
                                    <div class="absolute inset-x-3 top-3 h-3 rounded bg-white/95 shadow-2xs"></div>
                                    <div class="absolute inset-x-3 top-8 bottom-3 rounded bg-white/95 shadow-2xs"></div>
                                </div>
                                <div class="w-full flex items-start gap-2 min-w-0">
                                    <input type="radio" name="workspace_bg_preset" value="mint" :checked="workspacePreset === 'mint'" class="w-4 h-4 mt-0.5 text-teal-600 pointer-events-none shrink-0" tabindex="-1">
                                    <div class="min-w-0 flex-1 overflow-hidden">
                                        <p class="text-[13px] font-semibold text-slate-800 dark:text-slate-100 leading-snug m-0 break-words">
                                            {{ __('បៃតងស្រទន់') }}
                                        </p>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-tight mt-0.5 mb-0 font-sans break-words">
                                            #ECFDF5 · Soft Mint
                                        </p>
                                    </div>
                                </div>
                            </button>
                        </div>

                        {{-- 5. Custom Image Upload + Adjustable Soft White Tint Overlay --}}
                        <div class="border rounded-xl p-4 sm:p-5 transition"
                             :class="workspacePreset === 'custom' ? 'border-[#027658] bg-emerald-50/40 dark:bg-emerald-950/20' : 'border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/40'">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-16 h-12 rounded-lg overflow-hidden border border-slate-300 dark:border-slate-600 bg-slate-200 dark:bg-slate-800 shrink-0 flex items-center justify-center relative">
                                        <template x-if="workspaceDataUrl">
                                            <img :src="workspaceDataUrl" alt="Workspace Custom Preview" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="!workspaceDataUrl">
                                            <i data-lucide="image" class="w-5 h-5 text-slate-400"></i>
                                        </template>
                                    </div>
                                    <div>
                                        <p class="settings-subheading" style="margin:0;">
                                            {{ __('រូបភាពផ្ទាល់ខ្លួន (Custom Image Upload)') }}
                                        </p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 mb-0">
                                            {{ __('ផ្ទុកឡើងរូបភាពពីឧបករណ៍របស់អ្នក (រក្សាទុកក្នុង localStorage សម្រាប់តែគណនី/កម្មវិធីរុករកនេះ)។') }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    <button type="button"
                                            x-show="workspaceDataUrl && workspacePreset !== 'custom'"
                                            x-cloak
                                            @click="setWorkspacePreset('custom')"
                                            class="px-3 py-2 rounded-lg bg-[#027658] text-white text-xs font-semibold border-0 cursor-pointer transition">
                                        {{ __('ប្រើរូបភាពនេះ') }}
                                    </button>
                                    <label class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-[#027658] text-[#027658] dark:text-emerald-400 dark:border-emerald-500 text-xs sm:text-sm font-semibold hover:bg-[#027658]/10 cursor-pointer transition">
                                        <i data-lucide="upload" class="w-4 h-4"></i>
                                        <span>{{ __('ជ្រើសរើសរូបភាព') }}</span>
                                        <input type="file"
                                               accept="image/jpeg,image/png,image/webp"
                                               @change="uploadWorkspaceImage($event)"
                                               class="hidden">
                                    </label>
                                </div>
                            </div>

                            {{-- Soft White Tint Overlay Slider --}}
                            <div x-show="workspaceDataUrl" x-cloak class="mt-4 pt-4 border-t border-slate-200/80 dark:border-slate-700/80">
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <label for="workspaceOverlaySlider" class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                        {{ __('កម្រិតភាពស្រទន់ផ្ទៃខាងក្រោយ (Overlay Softness)') }}
                                    </label>
                                    <span class="text-size-badge" x-text="workspaceOverlay + '%'">82%</span>
                                </div>
                                <input type="range"
                                       id="workspaceOverlaySlider"
                                       min="20"
                                       max="95"
                                       step="5"
                                       x-model.number="workspaceOverlay"
                                       @input="setWorkspaceOverlay($event.target.value)"
                                       class="w-full h-2 bg-slate-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-teal-600">
                                <div class="flex justify-between text-[11px] font-medium text-slate-500 dark:text-slate-400 mt-1">
                                    <span>{{ __('រូបភាពច្បាស់ (20%)') }}</span>
                                    <span>{{ __('ស្រទន់ល្មម (82%)') }}</span>
                                    <span>{{ __('ស្រទន់ខ្លាំង (95%)') }}</span>
                                </div>
                            </div>

                            <p x-show="workspaceError" x-cloak x-text="workspaceError" class="text-xs text-rose-600 font-medium mt-2 mb-0"></p>
                        </div>
                    </div>
                </div>

                {{-- TAB: Security --}}
                <div x-show="activeTab === 'security'"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     style="display:none;">
                    <h3 class="settings-heading">{{ __('Account & Security') }}</h3>
                    <p class="settings-subtext">{{ __('Change your password to keep your account secure.') }}</p>

                    <form action="{{ route('settings.password') }}" method="POST" class="max-w-md">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label">{{ __('Current Password') }}</label>
                            <input type="password" name="current_password" required class="eadms-input w-full">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">{{ __('New Password') }}</label>
                            <input type="password" name="new_password" required minlength="8" class="eadms-input w-full">
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1.5">{{ __('Must be at least 8 characters.') }}</p>
                        </div>
                        <div class="mb-6">
                            <label class="form-label">{{ __('Confirm New Password') }}</label>
                            <input type="password" name="new_password_confirmation" required minlength="8" class="eadms-input w-full">
                        </div>

                        <button type="submit" class="btn-primary w-full sm:w-auto">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                            <span>{{ __('Save New Password') }}</span>
                        </button>
                    </form>

                    @if($canManageSecuritySettings ?? false)
                    <div class="mt-8 border-t border-slate-200 dark:border-slate-700 pt-7">
                        <h3 class="settings-heading">{{ __('Two-Factor Email OTP Verification') }}</h3>
                        <p class="settings-subtext">{{ __('Require a 6-digit verification code sent by email after password login for accounts with a real personal email address.') }}</p>

                        <form action="{{ route('settings.security') }}" method="POST" class="max-w-xl">
                            @csrf
                            <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-5 bg-slate-50/50 dark:bg-slate-900/40 flex flex-col gap-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <h4 class="settings-subheading">{{ __('Require 6-Digit Email OTP on Login') }}</h4>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1">
                                            {{ __('Accounts with placeholder @rpitssvr.edu.kh emails automatically bypass OTP so local testing and new staff logins are never locked out.') }}
                                        </p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                        <input type="checkbox" name="require_login_otp" value="1" class="sr-only peer" {{ ($requireLoginOtp ?? false) ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-teal-600"></div>
                                    </label>
                                </div>
                            </div>

                            <div class="mt-5">
                                <button type="submit" class="btn-primary cursor-pointer">
                                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                                    <span>{{ __('Save Security Settings') }}</span>
                                </button>
                            </div>
                        </form>
                    </div>
                    @endif
                </div>

                {{-- TAB: Notifications --}}
                <div x-show="activeTab === 'notifications'"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     style="display:none;">
                    <h3 class="settings-heading">{{ __('Notifications') }}</h3>
                    <p class="settings-subtext">{{ __('Configure alerts for new document activities.') }}</p>

                    <form action="{{ route('settings.preferences') }}" method="POST">
                        @csrf
                        <div class="flex flex-col gap-4 border border-slate-200 dark:border-slate-700 rounded-xl p-5 max-w-xl bg-slate-50/50 dark:bg-slate-900/40">

                            {{-- Toggle 1 --}}
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h4 class="settings-subheading">{{ __('Email alerts for new documents') }}</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1">{{ __('Send an email notification when a document is forwarded to you.') }}</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="email_alerts" value="1" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-teal-600"></div>
                                </label>
                            </div>

                            <hr class="border-slate-200 dark:border-slate-700">

                            {{-- Toggle 2 --}}
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h4 class="settings-subheading">{{ __('Sound Alerts') }}</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1">{{ __('Play a sound when a system notification arrives.') }}</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="sound_effects" value="1" class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-teal-600"></div>
                                </label>
                            </div>

                        </div>

                        <div class="mt-6">
                            <button type="submit" class="btn-primary">
                                <i data-lucide="check" class="w-4 h-4"></i>
                                <span>{{ __('Save Preferences') }}</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- TAB: Language & Timezone --}}
                <div x-show="activeTab === 'language'"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     style="display:none;">
                    <h3 class="settings-heading">{{ __('Language & Time') }}</h3>
                    <p class="settings-subtext">{{ __('Information about your system locale and connection.') }}</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="info-box">
                            <p class="info-box-label">{{ __('Timezone') }}</p>
                            <p class="info-box-value flex items-center gap-2">
                                <i data-lucide="clock" class="w-4 h-4 text-teal-600 dark:text-teal-400 shrink-0"></i>
                                <span>Asia/Phnom_Penh (ICT)</span>
                            </p>
                        </div>
                        <div class="info-box">
                            <p class="info-box-label">{{ __('Language') }}</p>
                            <p class="info-box-value flex items-center gap-2">
                                @if(app()->getLocale() === 'en')
                                    <svg width="20" height="14" viewBox="0 0 60 30" xmlns="http://www.w3.org/2000/svg" style="border-radius:2px; flex-shrink:0; display:block;" aria-hidden="true">
                                        <rect width="60" height="30" fill="#012169"/>
                                        <path d="M0,0 L60,30 M60,0 L0,30" stroke="#FFFFFF" stroke-width="6"/>
                                        <path d="M0,0 L60,30 M60,0 L0,30" stroke="#C8102E" stroke-width="3"/>
                                        <path d="M30,0 V30 M0,15 H60" stroke="#FFFFFF" stroke-width="10"/>
                                        <path d="M30,0 V30 M0,15 H60" stroke="#C8102E" stroke-width="6"/>
                                    </svg>
                                    <span>English (EN)</span>
                                @else
                                    <svg width="20" height="14" viewBox="0 0 32 20" xmlns="http://www.w3.org/2000/svg" style="border-radius:2px; flex-shrink:0; display:block;" aria-hidden="true">
                                        <rect width="32" height="20" fill="#032EA1"/>
                                        <rect y="5" width="32" height="10" fill="#E00025"/>
                                        <g fill="#FFFFFF">
                                            <rect x="11" y="12.5" width="10" height="1.5"/>
                                            <rect x="12" y="10.5" width="8" height="2"/>
                                            <polygon points="12.5,10.5 13.5,8 14.5,10.5"/>
                                            <polygon points="15,10.5 16,6.5 17,10.5"/>
                                            <polygon points="17.5,10.5 18.5,8 19.5,10.5"/>
                                        </g>
                                    </svg>
                                    <span>ភាសាខ្មែរ (Khmer)</span>
                                @endif
                            </p>
                        </div>
                        <div class="info-box">
                            <p class="info-box-label">{{ __('Current IP Address') }}</p>
                            <p class="info-box-value font-mono">{{ request()->ip() }}</p>
                        </div>
                        <div class="info-box">
                            <p class="info-box-label">{{ __('Browser / Agent') }}</p>
                            <p class="info-box-value truncate" title="{{ request()->userAgent() }}">{{ request()->userAgent() }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    /* ── Standard 2-Column Responsive Layout ── */
    .settings-layout {
        display: grid;
        grid-template-columns: 270px minmax(0, 1fr);
        gap: 1.5rem;
        align-items: start;
        width: 100%;
    }
    .settings-sidebar,
    .settings-content {
        width: 100%;
        min-width: 0;
    }
    @media (max-width: 991px) {
        .settings-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .settings-nav-card {
        display: flex;
        flex-direction: column;
        gap: 0.375rem;
        padding: 0.75rem;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.875rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
    }
    html.dark .settings-nav-card {
        background: #1e293b;
        border-color: #334155;
    }

    .settings-content {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.875rem;
        padding: 1.75rem 2rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
    }
    html.dark .settings-content {
        background: #1e293b;
        border-color: #334155;
    }
    @media (max-width: 640px) {
        .settings-content {
            padding: 1.25rem;
        }
    }

    /* ── Clean Khmer & English Headings (no smudged 800/900 weight) ── */
    .settings-heading {
        font-family: 'Inter', 'Khmer OS Siemreap', 'Siemreap', 'Noto Sans Khmer', sans-serif !important;
        font-size: 1.125rem;
        font-weight: 600 !important;
        line-height: 1.5 !important;
        color: #0f172a;
        margin: 0 0 0.25rem;
    }
    html.dark .settings-heading {
        color: #f1f5f9;
    }
    .settings-subheading {
        font-family: 'Inter', 'Khmer OS Siemreap', 'Siemreap', 'Noto Sans Khmer', sans-serif !important;
        font-size: 0.9375rem;
        font-weight: 600 !important;
        line-height: 1.5 !important;
        color: #0f172a;
        margin: 0;
    }
    html.dark .settings-subheading {
        color: #f1f5f9;
    }
    .settings-subtext {
        font-size: 0.875rem;
        line-height: 1.55;
        color: #64748b;
        margin: 0 0 1.5rem;
    }
    html.dark .settings-subtext {
        color: #94a3b8;
    }

    /* ── Sidebar Tabs ── */
    .tab-btn {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.7rem 0.875rem;
        border-radius: 0.625rem;
        border: none;
        background: transparent;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
        text-align: left;
        width: 100%;
    }
    .tab-label {
        font-family: 'Inter', 'Khmer OS Siemreap', 'Siemreap', sans-serif !important;
        font-size: 0.9375rem;
        font-weight: 600;
        line-height: 1.4;
    }
    .tab-icon {
        width: 2rem;
        height: 2rem;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }
    .tab-icon-idle {
        background: #f1f5f9;
        color: #64748b;
    }
    html.dark .tab-icon-idle {
        background: #334155;
        color: #94a3b8;
    }
    .tab-icon-active-indigo { background: #e0e7ff; color: #4338ca; }
    .tab-icon-active-emerald { background: #d1fae5; color: #047857; }
    .tab-icon-active-amber { background: #fef3c7; color: #b45309; }
    .tab-icon-active-sky { background: #e0f2fe; color: #0369a1; }
    html.dark .tab-icon-active-indigo { background: rgba(99, 102, 241, 0.2); color: #a5b4fc; }
    html.dark .tab-icon-active-emerald { background: rgba(16, 185, 129, 0.2); color: #6ee7b7; }
    html.dark .tab-icon-active-amber { background: rgba(245, 158, 11, 0.2); color: #fcd34d; }
    html.dark .tab-icon-active-sky { background: rgba(14, 165, 233, 0.2); color: #7dd3fc; }

    .inactive-tab {
        color: #475569;
    }
    .inactive-tab:hover {
        background-color: #f8fafc;
        color: #0f172a;
    }
    html.dark .inactive-tab {
        color: #cbd5e1;
    }
    html.dark .inactive-tab:hover {
        background-color: #334155;
        color: #ffffff;
    }

    .active-tab {
        background-color: #ecfdf5;
        color: #065f46;
        box-shadow: inset 3px 0 0 0 #027658;
    }
    html.dark .active-tab {
        background-color: rgba(20, 184, 166, 0.14);
        color: #f8fafc;
        box-shadow: inset 3px 0 0 0 #14b8a6;
    }

    /* ── Theme Option Cards ── */
    .theme-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.875rem;
        padding: 1.25rem;
        border-radius: 0.75rem;
        border: 2px solid #e2e8f0;
        background: #f8fafc;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease;
        width: 100%;
        overflow: hidden;
    }
    .theme-card-idle:hover {
        border-color: #94a3b8;
    }
    .theme-card-active {
        border-color: #027658;
        background: #ecfdf5;
    }
    .theme-card-footer {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        font-size: 14px;
    }
    .theme-card-label {
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
        white-space: nowrap;
    }
    html.dark .theme-card {
        background: #0f172a;
        border-color: #334155;
    }
    html.dark .theme-card-idle:hover {
        border-color: #64748b;
    }
    html.dark .theme-card-active {
        border-color: #14b8a6;
        background: rgba(20, 184, 166, 0.12);
    }
    html.dark .theme-card-label {
        color: #f1f5f9;
    }

    /* ── Text Size Slider UX ── */
    .text-size-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 13.5px;
        line-height: 1.3;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        background: #ccfbf1;
        color: #0f766e;
    }
    html.dark .text-size-badge {
        background: rgba(20, 184, 166, 0.2);
        color: #2dd4bf;
    }
    .reset-scale-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        line-height: 1.3;
        font-weight: 600;
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, opacity 0.15s ease;
    }
    .reset-scale-btn:hover:not(:disabled) {
        background: #e2e8f0;
        color: #0f172a;
    }
    .reset-scale-btn:disabled {
        opacity: 0.45;
        cursor: default;
    }
    html.dark .reset-scale-btn {
        background: #0f172a;
        border-color: #334155;
        color: #cbd5e1;
    }
    html.dark .reset-scale-btn:hover:not(:disabled) {
        background: #334155;
        color: #ffffff;
    }
    .text-size-box {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 1.25rem;
    }
    html.dark .text-size-box {
        background: #0f172a;
        border-color: #334155;
    }

    .back-dashboard-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        border-radius: 0.5rem;
        background: #f1f5f9;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    .back-dashboard-btn:hover {
        background: #e2e8f0;
    }
    html.dark .back-dashboard-btn {
        background: #334155;
        color: #f1f5f9;
        border-color: #475569;
    }
    html.dark .back-dashboard-btn:hover {
        background: #475569;
    }

    /* ── Info Boxes ── */
    .info-box {
        padding: 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        background-color: #f8fafc;
    }
    .info-box-label {
        font-size: 0.75rem;
        line-height: 1.3;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin: 0 0 0.375rem;
    }
    .info-box-value {
        font-size: 0.875rem;
        line-height: 1.4;
        font-weight: 600;
        color: #0f172a;
        margin: 0;
    }
    html.dark .info-box {
        background-color: #0f172a;
        border-color: #334155;
    }
    html.dark .info-box-label {
        color: #94a3b8;
    }
    html.dark .info-box-value {
        color: #f1f5f9;
    }
    .settings-nav-card,
    .settings-content {
        cursor: default;
    }
</style>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('settingsApp', () => ({
            activeTab: @js(session('active_tab', 'appearance')),
            currentTheme: localStorage.getItem('eadms_theme') || 'light',
            textSize: parseInt(localStorage.getItem('customTextSize') || '100', 10),
            workspacePreset: 'sky',
            workspaceDataUrl: '',
            workspaceOverlay: 82,
            workspaceError: '',

            init() {
                this.loadWorkspaceState();
                window.addEventListener('pageshow', () => {
                    this.currentTheme = localStorage.getItem('eadms_theme') || 'light';
                    this.loadWorkspaceState();
                });
                const backdrop = this.$el.closest('.content-area') || this.$el;
                backdrop.classList.add('cursor-pointer');
                backdrop.addEventListener('click', (event) => {
                    if (event.target.closest('.settings-nav-card, .settings-content, a, button, input, select, textarea, label, form')) {
                        return;
                    }
                    this.goBack();
                });
            },

            goBack() {
                if (window.history.length > 1 && document.referrer.includes(window.location.host)) {
                    window.history.back();
                } else {
                    window.location.href = @js(route('dashboard'));
                }
            },

            setTheme(theme) {
                var resolved = (theme === 'dark' || theme === 'system' || theme === 'light') ? theme : 'light';
                this.currentTheme = resolved;
                localStorage.setItem('eadms_theme', resolved);
                if (typeof window.applyEadmsTheme === 'function') {
                    window.applyEadmsTheme(resolved);
                } else {
                    var isDark = resolved === 'dark' || (resolved === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                    if (isDark) {
                        document.documentElement.classList.add('dark');
                        document.documentElement.setAttribute('data-theme', 'dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                        document.documentElement.setAttribute('data-theme', 'light');
                    }
                    if (typeof window.applyWorkspaceBg === 'function') {
                        window.applyWorkspaceBg();
                    }
                }
                window.dispatchEvent(new CustomEvent('theme-changed', { detail: resolved }));
            },

            setTextSize(val) {
                const parsed = parseInt(val, 10) || 100;
                this.textSize = parsed;
                localStorage.setItem('customTextSize', parsed);
                if (typeof window.updateTextScale === 'function') {
                    window.updateTextScale(parsed);
                }
            },

            resetTextSize() {
                this.setTextSize(100);
            },

            loadWorkspaceState() {
                try {
                    const saved = JSON.parse(localStorage.getItem('eadms_workspace_bg') || 'null');
                    if (saved && typeof saved === 'object') {
                        const rawPreset = saved.preset || 'sky';
                        this.workspaceDataUrl = saved.dataUrl || '';
                        this.workspaceOverlay = Math.min(95, Math.max(20, parseInt(saved.overlay ?? 82, 10) || 82));
                        if (rawPreset === 'custom' && this.workspaceDataUrl) {
                            this.workspacePreset = 'custom';
                        } else if (rawPreset === 'mint') {
                            this.workspacePreset = 'mint';
                        } else {
                            this.workspacePreset = 'sky';
                        }
                    }
                } catch (e) {}
            },

            saveAndApplyWorkspaceBg() {
                const payload = {
                    preset: this.workspacePreset,
                    dataUrl: this.workspaceDataUrl || '',
                    overlay: this.workspaceOverlay
                };
                try {
                    localStorage.setItem('eadms_workspace_bg', JSON.stringify(payload));
                    if (typeof window.applyWorkspaceBg === 'function') {
                        window.applyWorkspaceBg(payload);
                    }
                    return true;
                } catch (e) {
                    this.workspaceError = @js(__('រូបភាពមានទំហំធំពេកសម្រាប់រក្សាទុកក្នុងកម្មវិធីរុករក។'));
                    return false;
                }
            },

            setWorkspacePreset(preset) {
                this.workspaceError = '';
                this.workspacePreset = preset;
                this.saveAndApplyWorkspaceBg();
            },

            setWorkspaceOverlay(val) {
                this.workspaceOverlay = Math.min(95, Math.max(20, parseInt(val, 10) || 82));
                if (this.workspacePreset === 'custom' && this.workspaceDataUrl) {
                    this.saveAndApplyWorkspaceBg();
                }
            },

            resetWorkspaceBg() {
                this.workspaceError = '';
                this.workspacePreset = 'sky';
                this.saveAndApplyWorkspaceBg();
            },

            uploadWorkspaceImage(event) {
                const file = event.target.files[0];
                if (!file) return;
                this.workspaceError = '';

                if (!file.type || !file.type.startsWith('image/')) {
                    this.workspaceError = @js(__('សូមជ្រើសរើសឯកសាររូបភាព (JPG, PNG, WEBP)។'));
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

                        let dataUrl = canvas.toDataURL('image/jpeg', 0.82);
                        if (dataUrl.length > 3500000) {
                            dataUrl = canvas.toDataURL('image/jpeg', 0.65);
                        }

                        const prevUrl = this.workspaceDataUrl;
                        const prevPreset = this.workspacePreset;
                        this.workspaceDataUrl = dataUrl;
                        this.workspacePreset = 'custom';
                        if (!this.saveAndApplyWorkspaceBg()) {
                            this.workspaceDataUrl = prevUrl;
                            this.workspacePreset = prevPreset;
                        }
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
                event.target.value = '';
            }
        }));
    });
</script>
@endsection

@extends('layouts.admin')

@section('title', 'ការកំណត់')
@section('page-title', 'ការកំណត់ (Settings)')
@section('breadcrumb', 'EADMS / ការកំណត់')

@section('content')
<div x-data="settingsApp()" class="settings-container">
    
    <div style="display:flex; flex-direction:column; gap:1.5rem; max-width:1000px; margin:0 auto;">
        
        {{-- ── Settings Header ── --}}
        <x-page-header :title="__('ការកំណត់ប្រព័ន្ធ')" :subtitle="__('គ្រប់គ្រងគណនី សុវត្ថិភាព រូបរាង និងការជូនដំណឹងរបស់អ្នក។')" />

        <div style="display:grid; grid-template-columns:1fr; gap:1.5rem;" class="lg:grid-cols-4">
            
            {{-- ── Sidebar Menu (Tabs) ── --}}
            <div class="settings-sidebar lg:col-span-1">
                <nav class="flex flex-col gap-1 p-3 bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 transition-colors duration-200">
                    
                    <button @click="activeTab = 'appearance'" :class="activeTab === 'appearance' ? 'active-tab' : 'inactive-tab'" class="tab-btn">
                        <div class="tab-icon" :class="activeTab === 'appearance' ? 'bg-indigo-100 text-indigo-600 dark:bg-indigo-900 dark:text-indigo-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300'">
                            🎨
                        </div>
                        <span class="font-khmer" style="font-weight:600; font-size:0.875rem;">រូបរាង & ពណ៌</span>
                    </button>
                    
                    <button @click="activeTab = 'security'" :class="activeTab === 'security' ? 'active-tab' : 'inactive-tab'" class="tab-btn">
                        <div class="tab-icon" :class="activeTab === 'security' ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300'">
                            🔒
                        </div>
                        <span class="font-khmer" style="font-weight:600; font-size:0.875rem;">គណនី & សុវត្ថិភាព</span>
                    </button>

                    <button @click="activeTab = 'notifications'" :class="activeTab === 'notifications' ? 'active-tab' : 'inactive-tab'" class="tab-btn">
                        <div class="tab-icon" :class="activeTab === 'notifications' ? 'bg-amber-100 text-amber-600 dark:bg-amber-900 dark:text-amber-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300'">
                            🔔
                        </div>
                        <span class="font-khmer" style="font-weight:600; font-size:0.875rem;">ការជូនដំណឹង</span>
                    </button>

                    <button @click="activeTab = 'language'" :class="activeTab === 'language' ? 'active-tab' : 'inactive-tab'" class="tab-btn">
                        <div class="tab-icon" :class="activeTab === 'language' ? 'bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300'">
                            🌐
                        </div>
                        <span class="font-khmer" style="font-weight:600; font-size:0.875rem;">ភាសា & ពេលវេលា</span>
                    </button>

                </nav>
            </div>

            {{-- ── Main Content Area ── --}}
            <div class="settings-content lg:col-span-3 bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 transition-colors duration-200 p-6 md:p-8">
                
                {{-- TAB: Appearance --}}
                <div x-show="activeTab === 'appearance'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" style="display:none;">
                    <h3 class="font-khmer-title text-slate-900 dark:text-slate-200" style="font-size:1.125rem; margin:0 0 0.25rem;">រូបរាង & ពណ៌ប្រព័ន្ធ</h3>
                    <p class="text-slate-600 dark:text-slate-300 font-medium font-khmer mb-6" style="font-size:0.875rem;">ប្តូររូបរាងប្រព័ន្ធទៅតាមចំណូលចិត្តរបស់អ្នក (Light / Dark Mode)។</p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        
                        {{-- Light Mode --}}
                        <div @click="setTheme('light')" class="theme-card h-auto break-words cursor-pointer border-2 rounded-xl p-6 flex flex-col items-center gap-4 transition-all"
                             :class="currentTheme === 'light' ? 'border-blue-500 bg-blue-50/50 dark:bg-slate-700/80' : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:border-blue-300'">
                            <div class="w-full h-24 bg-slate-100 rounded-lg border border-slate-200 overflow-hidden relative">
                                <div class="absolute top-0 left-0 w-full h-4 bg-white border-b border-slate-200"></div>
                                <div class="absolute top-4 left-0 w-1/4 h-full bg-slate-200 border-r border-slate-300"></div>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="radio" name="theme" value="light" :checked="currentTheme === 'light'" class="w-4 h-4 text-blue-600">
                                <span class="font-khmer font-medium text-slate-700 dark:text-slate-200 text-center">☀️ ផ្ទៃភ្លឺ (Light)</span>
                            </div>
                        </div>

                        {{-- Dark Mode --}}
                        <div @click="setTheme('dark')" class="theme-card h-auto break-words cursor-pointer border-2 rounded-xl p-6 flex flex-col items-center gap-4 transition-all"
                             :class="currentTheme === 'dark' ? 'border-blue-500 bg-blue-50/50 dark:bg-slate-700/80' : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:border-blue-300'">
                            <div class="w-full h-24 bg-slate-800 rounded-lg border border-slate-700 overflow-hidden relative">
                                <div class="absolute top-0 left-0 w-full h-4 bg-slate-900 border-b border-slate-700"></div>
                                <div class="absolute top-4 left-0 w-1/4 h-full bg-slate-700 border-r border-slate-600"></div>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="radio" name="theme" value="dark" :checked="currentTheme === 'dark'" class="w-4 h-4 text-blue-600">
                                <span class="font-khmer font-medium text-slate-700 dark:text-slate-200 text-center">🌙 ផ្ទៃងងឹត (Dark)</span>
                            </div>
                        </div>

                        {{-- System Default --}}
                        <div @click="setTheme('system')" class="theme-card h-auto break-words cursor-pointer border-2 rounded-xl p-6 flex flex-col items-center gap-4 transition-all"
                             :class="currentTheme === 'system' ? 'border-blue-500 bg-blue-50/50 dark:bg-slate-700/80' : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:border-blue-300'">
                            <div class="w-full h-24 bg-gradient-to-r from-slate-100 to-slate-800 rounded-lg border border-slate-300 dark:border-slate-600 flex items-center justify-center relative overflow-hidden">
                                <div class="absolute inset-0 flex">
                                    <div class="w-1/2 bg-white/80"></div>
                                    <div class="w-1/2 bg-slate-900/80"></div>
                                </div>
                                <i data-lucide="monitor" class="w-8 h-8 text-slate-400 z-10"></i>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="radio" name="theme" value="system" :checked="currentTheme === 'system'" class="w-4 h-4 text-blue-600">
                                <span class="font-khmer font-medium text-slate-700 dark:text-slate-200 text-center">💻 ស្វ័យប្រវត្តិ</span>
                            </div>
                        </div>

                    </div>

                    {{-- Text Size Accessibility Slider --}}
                    <div class="mt-8 border-t border-slate-200 dark:border-slate-700 pt-8">
                        <h3 class="font-khmer-title text-slate-900 dark:text-slate-200" style="font-size:1.125rem; margin:0 0 0.25rem;">ទំហំអក្សរ (Text Size)</h3>
                        <p class="text-slate-600 dark:text-slate-300 font-medium font-khmer mb-6" style="font-size:0.875rem;">ផ្លាស់ប្តូរទំហំអក្សរសម្រាប់កម្មវិធីទាំងមូល។</p>

                        <div class="max-w-md h-auto break-words flex flex-col gap-4 bg-slate-50 dark:bg-slate-800/50 rounded-xl p-6 border border-slate-200 dark:border-slate-700">
                            <input type="range" id="textSizeSlider" min="80" max="150" value="100" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer dark:bg-slate-700 accent-blue-600" oninput="window.updateTextScale(this.value)" onchange="localStorage.setItem('customTextSize', this.value)">
                            <script>
                                document.getElementById('textSizeSlider').value = localStorage.getItem('customTextSize') || 100;
                            </script>
                            <div class="flex justify-between text-xs font-semibold text-slate-600 dark:text-slate-300 mt-3 font-inter">
                                <span>80%</span>
                                <span>100% (Default)</span>
                                <span>150%</span>
                            </div>
                        </div>
                    </div>

                    {{-- Back to Dashboard Button --}}
                    <div class="mt-8 flex justify-end">
                        <a href="/dashboard" class="px-5 py-2.5 bg-slate-200 text-slate-800 rounded-lg hover:bg-slate-300 dark:bg-slate-700 dark:text-slate-200 dark:hover:bg-slate-600 font-semibold transition-colors flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            {{ __('Back to Dashboard') }}
                        </a>
                    </div>
                </div>

                {{-- TAB: Security --}}
                <div x-show="activeTab === 'security'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" style="display:none;">
                    <h3 class="font-khmer-title text-slate-900 dark:text-slate-200" style="font-size:1.125rem; margin:0 0 0.25rem;">គណនី & សុវត្ថិភាព</h3>
                    <p class="text-slate-600 dark:text-slate-300 font-medium font-khmer mb-6" style="font-size:0.875rem;">ផ្លាស់ប្តូរលេខសម្ងាត់របស់អ្នក ដើម្បីរក្សាសុវត្ថិភាពគណនី។</p>

                    <form action="{{ route('settings.password') }}" method="POST" class="max-w-md">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 font-khmer mb-2">លេខសម្ងាត់ចាស់ (Old Password)</label>
                            <input type="password" name="current_password" required class="eadms-input w-full dark:bg-slate-700 dark:border-slate-600 dark:text-slate-200 transition-colors">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 font-khmer mb-2">លេខសម្ងាត់ថ្មី (New Password)</label>
                            <input type="password" name="new_password" required minlength="8" class="eadms-input w-full dark:bg-slate-700 dark:border-slate-600 dark:text-slate-200 transition-colors">
                            <p class="text-xs text-slate-600 dark:text-slate-300 font-medium mt-1 font-khmer">ត្រូវមានយ៉ាងហោចណាស់ ៨ តួអក្សរ។</p>
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 font-khmer mb-2">បញ្ជាក់លេខសម្ងាត់ថ្មី (Confirm)</label>
                            <input type="password" name="new_password_confirmation" required minlength="8" class="eadms-input w-full dark:bg-slate-700 dark:border-slate-600 dark:text-slate-200 transition-colors">
                        </div>
                        
                        <button type="submit" class="btn-primary w-full md:w-auto font-khmer">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                            រក្សាទុកលេខសម្ងាត់ថ្មី
                        </button>
                    </form>
                </div>

                {{-- TAB: Notifications --}}
                <div x-show="activeTab === 'notifications'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" style="display:none;">
                    <h3 class="font-khmer-title text-slate-900 dark:text-slate-200" style="font-size:1.125rem; margin:0 0 0.25rem;">ការជូនដំណឹង (Notifications)</h3>
                    <p class="text-slate-600 dark:text-slate-300 font-medium font-khmer mb-6" style="font-size:0.875rem;">កំណត់ការទទួលដំណឹងនៅពេលមានសកម្មភាពឯកសារថ្មីៗ។</p>

                    <form action="{{ route('settings.preferences') }}" method="POST">
                        @csrf
                        <div class="flex flex-col gap-4 border border-slate-200 dark:border-slate-700 rounded-xl p-4 max-w-xl">
                            
                            {{-- Toggle 1 --}}
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-semibold text-slate-800 dark:text-slate-200 font-khmer text-sm">អុីមែលជូនដំណឹងពេលមានលិខិតថ្មី</h4>
                                    <p class="text-xs text-slate-600 dark:text-slate-300 font-medium font-khmer mt-1">ផ្ញើអ៊ីមែលប្រាប់ពេលមានឯកសារបញ្ជូនមករកអ្នក។</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="email_alerts" value="1" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>

                            <hr class="border-slate-100 dark:border-slate-700">

                            {{-- Toggle 2 --}}
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-semibold text-slate-800 dark:text-slate-200 font-khmer text-sm">សំឡេងជូនដំណឹង (Sound Alerts)</h4>
                                    <p class="text-xs text-slate-600 dark:text-slate-300 font-medium font-khmer mt-1">ចាក់សំឡេងពេលមានការជូនដំណឹងនៅលើប្រព័ន្ធ។</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="sound_effects" value="1" class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>

                        </div>
                        
                        <div class="mt-6">
                            <button type="submit" class="btn-primary font-khmer">រក្សាទុកការកំណត់</button>
                        </div>
                    </form>
                </div>

                {{-- TAB: Language & Timezone --}}
                <div x-show="activeTab === 'language'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" style="display:none;">
                    <h3 class="font-khmer-title text-slate-900 dark:text-slate-200" style="font-size:1.125rem; margin:0 0 0.25rem;">ភាសា & ពេលវេលា</h3>
                    <p class="text-slate-600 dark:text-slate-300 font-medium font-khmer mb-6" style="font-size:0.875rem;">ព័ត៌មានអំពីប្រព័ន្ធ និងការតភ្ជាប់របស់អ្នក។</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="info-box p-4 border border-slate-200 dark:border-slate-700 rounded-xl">
                            <p class="text-xs text-slate-600 dark:text-slate-300 font-semibold uppercase mb-1">Timezone</p>
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-200 flex items-center gap-2">
                                🌏 Asia/Phnom_Penh (ICT)
                            </p>
                        </div>
                        <div class="info-box p-4 border border-slate-200 dark:border-slate-700 rounded-xl">
                            <p class="text-xs text-slate-600 dark:text-slate-300 font-semibold uppercase mb-1">Language</p>
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-200 flex items-center gap-2">
                                🇰🇭 ភាសាខ្មែរ (Khmer)
                            </p>
                        </div>
                        <div class="info-box p-4 border border-slate-200 dark:border-slate-700 rounded-xl">
                            <p class="text-xs text-slate-600 dark:text-slate-300 font-semibold uppercase mb-1">Current IP Address</p>
                            <p class="text-sm font-mono font-semibold text-slate-900 dark:text-slate-200">{{ request()->ip() }}</p>
                        </div>
                        <div class="info-box p-4 border border-slate-200 dark:border-slate-700 rounded-xl">
                            <p class="text-xs text-slate-600 dark:text-slate-300 font-semibold uppercase mb-1">Browser / Agent</p>
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-200 truncate" title="{{ request()->userAgent() }}">{{ request()->userAgent() }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .font-khmer { font-family: 'Siemreap', sans-serif; }
    
    .tab-btn {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        border-radius: 0.5rem;
        border: none;
        background: transparent;
        cursor: pointer;
        transition: all 0.2s;
        text-align: left;
    }
    
    .tab-icon {
        width: 2rem;
        height: 2rem;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
        transition: all 0.2s;
    }

    .inactive-tab {
        color: #475569;
    }
    .inactive-tab:hover {
        background-color: #F1F5F9;
    }
    
    /* Dark mode inactive hover */
    html.dark .inactive-tab { color: #CBD5E1; }
    html.dark .inactive-tab:hover { background-color: #334155; color: #FFFFFF; }

    .active-tab {
        background-color: #E2E8F0;
        color: #0F172A;
        box-shadow: inset 3px 0 0 0 #3B82F6;
    }
    html.dark .active-tab {
        background-color: #334155; /* Layer 2: Interactive */
        color: #FFFFFF;
        box-shadow: inset 3px 0 0 0 #60A5FA;
    }

    /* Info Box styling for Settings tab */
    .info-box {
        background-color: #FFFFFF;
    }
    html.dark .info-box {
        background-color: #1E293B !important;
        border-color: #334155 !important;
    }
    html.dark .info-box p.text-sm {
        color: #FFFFFF !important;
    }
    html.dark .info-box p.text-xs {
        color: #CBD5E1 !important;
    }

    /* Fallback Overrides for Settings Typography */
    html.dark .settings-container h2, 
    html.dark .settings-container h3, 
    html.dark .settings-container h4 { 
        color: #FFFFFF !important; 
    }
    html.dark .settings-container p, 
    html.dark .settings-container label { 
        color: #CBD5E1 !important; 
    }
    
    html.dark .theme-card span {
        color: #E2E8F0 !important; /* Force light text for radio cards */
    }

    html.dark .settings-sidebar nav, html.dark .settings-content {
        background-color: #1E293B !important;
        border-color: #334155 !important;
    }
</style>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('settingsApp', () => ({
            activeTab: 'appearance',
            currentTheme: localStorage.getItem('theme') || 'system',
            
            init() {
                // Initialize something if needed
            },
            
            setTheme(theme) {
                this.currentTheme = theme;
                // Dispatch event to the adminLayout root component to handle the <html> class change
                window.dispatchEvent(new CustomEvent('theme-changed', { detail: theme }));
            }
        }));
    });
</script>
@endsection

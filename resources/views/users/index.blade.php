@extends('layouts.admin')

@section('title', __('គ្រប់គ្រងអ្នកប្រើប្រាស់'))
@section('page-title', __('អ្នកប្រើប្រាស់'))
@section('breadcrumb', 'EADMS / ' . __('អ្នកប្រើប្រាស់'))

@section('content')
<div x-data="userManagement()" style="display:flex; flex-direction:column; gap:1.75rem;">

    {{-- Header & Actions --}}
    <x-page-header :subtitle="__('គ្រប់គ្រងគណនី និងសិទ្ធិប្រើប្រាស់ក្នុងប្រព័ន្ធ')">
        <x-slot:title>
            <div class="flex flex-wrap items-center gap-2.5">
                <span>{{ __('បញ្ជីអ្នកប្រើប្រាស់') }}</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold font-khmer bg-teal-50 dark:bg-teal-950/50 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-800">
                    {{ __('សរុប') }} {{ $users->total() }} {{ __('គណនី') }}
                </span>
            </div>
        </x-slot:title>
        <x-slot:actions>
            <button @click="openCreateModal()" class="btn-primary inline-flex items-center gap-2 font-khmer shadow-sm hover:shadow transition-all cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                {{ __('Create New User') }}
            </button>
        </x-slot:actions>
    </x-page-header>

    {{-- Search & Filter Toolbar --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-gray-200 dark:border-slate-700 p-4">
        <form action="{{ route('users.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-2 lg:col-span-3 min-w-0">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5 font-khmer">{{ __('ស្វែងរក') }}</label>
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="{{ __('Search name, username, or email...') }}"
                           class="eadms-input w-full min-h-[42px] pl-9 py-2 text-sm font-khmer dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
                </div>
            </div>

            <div class="lg:col-span-2 min-w-0">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5 font-khmer">{{ __('តួនាទី') }}</label>
                <select name="role_id" class="eadms-input w-full min-h-[42px] py-2 text-sm font-khmer dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
                    <option value="">{{ __('All Roles') }}</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->role_id }}" {{ (string) request('role_id') === (string) $role->role_id ? 'selected' : '' }}>
                            {{ $role->display_label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-3 min-w-0">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5 font-khmer">{{ __('ការិយាល័យ / ដេប៉ាតឺម៉ង់') }}</label>
                <select name="department_id" class="eadms-input w-full min-h-[42px] py-2 text-sm font-khmer dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
                    <option value="">{{ __('All Offices / Departments') }}</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->department_id }}" {{ (string) request('department_id') === (string) $dept->department_id ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'en' && !empty($dept->name_en) ? $dept->name_en : $dept->department_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2 min-w-0">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5 font-khmer">{{ __('ស្ថានភាព') }}</label>
                <select name="status" class="eadms-input w-full min-h-[42px] py-2 text-sm font-khmer dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('សកម្ម') }}</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>{{ __('អសកម្ម') }}</option>
                </select>
            </div>

            <div class="sm:col-span-2 lg:col-span-2 flex items-center gap-2">
                <button type="submit" class="btn-primary flex-1 min-h-[42px] justify-center inline-flex items-center gap-1.5 py-2 px-3 text-sm font-khmer cursor-pointer">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                    {{ __('ចម្រាញ់') }}
                </button>
                @if(request()->anyFilled(['search', 'role_id', 'department_id', 'status']))
                    <a href="{{ route('users.index') }}"
                       class="btn-outline min-h-[42px] min-w-[42px] inline-flex items-center justify-center px-3 py-2 text-sm font-khmer shrink-0"
                       title="{{ __('Reset Filters') }}">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Data Table --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-gray-200 dark:border-slate-700 overflow-hidden">
        <div class="overflow-x-auto w-full" style="-webkit-overflow-scrolling: touch;">
            <table class="w-full min-w-[760px] text-left font-khmer border-collapse">
                <thead class="bg-primary text-white border-b border-emerald-900/40">
                    <tr>
                        <th scope="col" class="px-4 py-3.5 min-w-[280px] text-xs font-bold uppercase tracking-wider text-white">
                            {{ __('ឈ្មោះ / អ៊ីមែល') }}
                        </th>
                        <th scope="col" class="px-4 py-3.5 text-xs font-bold uppercase tracking-wider text-white whitespace-nowrap">
                            {{ __('តួនាទី') }}
                        </th>
                        <th scope="col" class="px-4 py-3.5 text-xs font-bold uppercase tracking-wider text-white">
                            {{ __('ការិយាល័យ / ដេប៉ាតឺម៉ង់') }}
                        </th>
                        <th scope="col" class="px-4 py-3.5 text-xs font-bold uppercase tracking-wider text-white text-center whitespace-nowrap w-[1%]">
                            {{ __('ស្ថានភាព') }}
                        </th>
                        <th scope="col" class="px-4 py-3.5 text-xs font-bold uppercase tracking-wider text-white text-right whitespace-nowrap w-[1%]">
                            {{ __('សកម្មភាព') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-200 dark:divide-slate-700">
                    @forelse($users as $user)
                        <tr class="bg-white dark:bg-slate-800 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors duration-150 border-b border-gray-200 dark:border-slate-700">
                            {{-- Name & Email --}}
                            @php
                                $userPhotoPath = $user->avatar ?: $user->profile?->avatar;
                                $hasUserPhoto = !empty($userPhotoPath) && \Illuminate\Support\Facades\Storage::disk('public')->exists($userPhotoPath);
                                $userTrimmedName = trim((string) ($user->name ?? 'U'));
                                $userInitial = mb_substr($userTrimmedName !== '' ? $userTrimmedName : 'U', 0, 1, 'UTF-8');
                                if (preg_match('/^[a-z]/u', $userInitial)) {
                                    $userInitial = mb_strtoupper($userInitial, 'UTF-8');
                                }
                            @endphp
                            <td class="px-4 py-3.5 min-w-[280px]">
                                <div class="flex items-start gap-3">
                                    @if($hasUserPhoto)
                                        <img src="{{ asset('storage/' . ltrim($userPhotoPath, '/')) }}"
                                             alt="{{ $user->name }}"
                                             class="w-10 h-10 rounded-full object-cover shrink-0 border border-gray-200 dark:border-slate-600 shadow-sm mt-0.5"
                                             onerror="this.style.display='none'; if (this.nextElementSibling) this.nextElementSibling.style.display='flex';">
                                        <div style="display:none;"
                                             class="w-10 h-10 rounded-full shrink-0 border border-gray-200 dark:border-slate-600 shadow-sm mt-0.5 flex items-center justify-center bg-[#027658] text-white font-semibold text-xs leading-none overflow-hidden select-none"
                                             aria-hidden="true">{{ $userInitial }}</div>
                                    @else
                                        <div style="display:flex;"
                                             class="w-10 h-10 rounded-full shrink-0 border border-gray-200 dark:border-slate-600 shadow-sm mt-0.5 flex items-center justify-center bg-[#027658] text-white font-semibold text-xs leading-none overflow-hidden select-none"
                                             aria-hidden="true">{{ $userInitial }}</div>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <div class="text-gray-900 dark:text-slate-100 font-semibold font-khmer text-base leading-snug">
                                            {{ $user->name }}
                                        </div>
                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1 mt-1" x-data="{ revealed: false }">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-xs font-mono shrink-0">
                                                {{ '@' . $user->username }}
                                            </span>
                                            @if((int) auth()->id() === (int) $user->user_id)
                                                <span class="text-gray-600 dark:text-slate-400 text-sm font-sans break-all sm:break-normal">
                                                    {{ $user->email }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 text-gray-600 dark:text-slate-400 text-sm font-sans break-all sm:break-normal">
                                                    <span x-text="revealed ? @js($user->email) : @js($user->maskedEmail())">{{ $user->maskedEmail() }}</span>
                                                    <button type="button"
                                                            @click="revealed = !revealed"
                                                            :title="revealed ? '{{ __('Hide Email') }}' : '{{ __('Reveal Email') }}'"
                                                            class="text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors cursor-pointer inline-flex items-center">
                                                        <i x-show="!revealed" data-lucide="eye" class="w-3.5 h-3.5"></i>
                                                        <i x-show="revealed" x-cloak data-lucide="eye-off" class="w-3.5 h-3.5"></i>
                                                    </button>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Role --}}
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @php
                                    $roleBadgeClass = match($user->role?->role_name) {
                                        'admin'           => 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800/60',
                                        'director'        => 'bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300 border-purple-200 dark:border-purple-800/60',
                                        'deputy_director' => 'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300 border-indigo-200 dark:border-indigo-800/60',
                                        'head_dept'       => 'bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 border-blue-200 dark:border-blue-800/60',
                                        'admin_staff'     => 'bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-300 border-teal-200 dark:border-teal-800/60',
                                        default           => 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-600',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold font-khmer border {{ $roleBadgeClass }}">
                                    {{ $user->role?->display_label ?? 'N/A' }}
                                </span>
                            </td>

                            {{-- Department --}}
                            <td class="px-4 py-3.5 text-sm text-gray-700 dark:text-slate-300 font-khmer font-medium max-w-[220px]">
                                {{ app()->getLocale() == 'en' && $user->department && !empty($user->department->name_en) ? $user->department->name_en : ($user->department->department_name ?? '—') }}
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-3.5 whitespace-nowrap text-center w-[1%]">
                                @if($user->status === 'active')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium font-khmer bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        {{ __('សកម្ម') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium font-khmer bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800/60">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        {{ __('អសកម្ម') }}
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-3.5 whitespace-nowrap text-right w-[1%]">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    @if($user->profile)
                                        <a href="{{ route('profiles.show', $user->user_id) }}"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gray-50 dark:bg-slate-700 hover:bg-teal-50 dark:hover:bg-teal-900/40 text-gray-600 dark:text-slate-300 hover:text-teal-600 dark:hover:text-teal-400 border border-gray-200 dark:border-slate-600 hover:border-teal-200 transition-colors shadow-xs"
                                           title="{{ __('View Staff Profile') }}">
                                            <i data-lucide="id-card" class="w-4 h-4"></i>
                                        </a>
                                    @endif

                                    @php
                                        $editUserPayload = $user->only([
                                            'user_id',
                                            'name',
                                            'username',
                                            'email',
                                            'position',
                                            'role_id',
                                            'department_id',
                                            'status',
                                        ]);
                                    @endphp
                                    <button @click="openEditModal({{ \Illuminate\Support\Js::from($editUserPayload) }})"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gray-50 dark:bg-slate-700 hover:bg-blue-50 dark:hover:bg-blue-900/40 text-gray-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 border border-gray-200 dark:border-slate-600 hover:border-blue-200 transition-colors shadow-xs cursor-pointer"
                                            title="{{ __('កែប្រែ') }}">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </button>

                                    @if(auth()->id() !== $user->user_id)
                                        <form action="{{ route('users.toggle-status', $user->user_id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gray-50 dark:bg-slate-700 border border-gray-200 dark:border-slate-600 transition-colors shadow-xs cursor-pointer {{ $user->status === 'active' ? 'text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-950/40 hover:border-amber-200' : 'text-emerald-600 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 hover:border-emerald-200' }}"
                                                    title="{{ $user->status === 'active' ? __('Deactivate User') : __('Activate User') }}">
                                                <i data-lucide="power" class="w-4 h-4"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('users.destroy', $user->user_id) }}" method="POST" onsubmit="return confirm('{{ __('តើអ្នកពិតជាចង់លុបអ្នកប្រើប្រាស់នេះមែនទេ?') }}');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gray-50 dark:bg-slate-700 hover:bg-red-50 dark:hover:bg-rose-900/40 text-gray-600 dark:text-slate-300 hover:text-red-600 dark:hover:text-rose-400 border border-gray-200 dark:border-slate-600 hover:border-red-200 transition-colors shadow-xs cursor-pointer"
                                                    title="{{ __('លុប') }}">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-slate-400 font-khmer">
                                <i data-lucide="users" class="w-10 h-10 mx-auto text-gray-300 dark:text-slate-600 mb-3"></i>
                                <p class="text-base font-medium text-gray-600 dark:text-slate-300">{{ __('មិនមានអ្នកប្រើប្រាស់ទេ') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="px-4 py-3 border-t border-gray-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/80">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    {{-- User Modal (Create & Edit) --}}
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
         
        <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <form :action="formAction" method="POST" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <template x-if="isEdit">
                    @method('PUT')
                </template>

                <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-700 flex items-center justify-between bg-slate-50 dark:bg-slate-800/80 rounded-t-xl">
                    <h2 class="font-khmer-title text-xl text-slate-900 dark:text-slate-100 font-bold" x-text="isEdit ? '{{ __('កែប្រែអ្នកប្រើប្រាស់') }}' : '{{ __('បង្កើតអ្នកប្រើប្រាស់ថ្មី') }}'"></h2>
                    <button type="button" @click="closeModal()" class="text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 cursor-pointer">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>

                <div class="p-4 sm:p-6 grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5 text-slate-800 dark:text-slate-200" style="font-family:'Siemreap',sans-serif;">
                    
                    {{-- Name --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">{{ __('ឈ្មោះពេញ') }}</label>
                        <input type="text" name="name" x-model="formData.name" required class="eadms-input w-full" placeholder="{{ __('បញ្ចូលឈ្មោះពេញ') }}">
                    </div>

                    {{-- Username --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">{{ __('ឈ្មោះគណនី (Username)') }}</label>
                        <input type="text" name="username" x-model="formData.username" required class="eadms-input w-full" placeholder="Ex: admin.it">
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">{{ __('អ៊ីមែល (Email)') }}</label>
                        <input type="email" name="email" x-model="formData.email" required class="eadms-input w-full" placeholder="Ex: email@rpitssvr.edu.kh">
                    </div>

                    {{-- Password --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">{{ __('ពាក្យសម្ងាត់') }} <span x-show="isEdit" class="text-xs font-normal text-slate-500 dark:text-slate-400">{{ __('(ទុកទទេបើមិនចង់ដូរ)') }}</span></label>
                        <input type="password" name="password" class="eadms-input w-full" :required="!isEdit" placeholder="••••••••" autocomplete="new-password">
                    </div>

                    {{-- Position --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">{{ __('មុខតំណែង') }}</label>
                        <input type="text" name="position" x-model="formData.position" class="eadms-input w-full" placeholder="{{ __('បញ្ចូលមុខតំណែង') }}">
                    </div>

                    {{-- Role --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">{{ __('តួនាទី (Role)') }}</label>
                        <select name="role_id" x-model="formData.role_id" required class="eadms-input w-full">
                            <option value="">{{ __('-- ជ្រើសរើសតួនាទី --') }}</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->role_id }}">{{ $role->display_label }} ({{ $role->role_name }})</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Department --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">{{ __('ការិយាល័យ / ដេប៉ាតឺម៉ង់') }}</label>
                        <select name="department_id" x-model="formData.department_id" class="eadms-input w-full">
                            <option value="">{{ __('-- ជ្រើសរើសទីតាំង (បើមាន) --') }}</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->department_id }}">{{ app()->getLocale() == 'en' && !empty($dept->name_en) ? $dept->name_en : $dept->department_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status --}}
                    <div x-show="isEdit">
                        <label class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">{{ __('ស្ថានភាព') }}</label>
                        <select name="status" x-model="formData.status" class="eadms-input w-full">
                            <option value="active">{{ __('សកម្ម (Active)') }}</option>
                            <option value="inactive">{{ __('អសកម្ម (Inactive)') }}</option>
                        </select>
                    </div>

                    {{-- Avatar --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-2">{{ __('រូបថតប្រវត្តិរូប (Avatar)') }}</label>
                        <input type="file" name="avatar" accept="image/*" class="eadms-input w-full p-2">
                        <p class="text-xs text-slate-600 dark:text-slate-400 font-medium mt-1">{{ __('អនុញ្ញាត: JPG, PNG, GIF ។ ទំហំអតិបរមា 2MB។') }}</p>
                    </div>

                </div>

                <div class="px-4 sm:px-6 py-4 bg-slate-50 dark:bg-slate-800/80 border-t border-gray-100 dark:border-slate-700 flex flex-wrap justify-end gap-3 rounded-b-xl" style="font-family:'Siemreap',sans-serif;">
                    <button type="button" @click="closeModal()" class="btn-outline min-h-[40px]">{{ __('បោះបង់') }}</button>
                    <button type="submit" class="btn-primary min-h-[40px]" x-text="isEdit ? '{{ __('រក្សាទុក') }}' : '{{ __('បង្កើត') }}'"></button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function userManagement() {
    return {
        modalOpen: false,
        isEdit: false,
        formAction: '{{ route('users.store') }}',
        formData: {
            name: '',
            username: '',
            email: '',
            position: '',
            role_id: '',
            department_id: '',
            status: 'active'
        },
        openCreateModal() {
            this.isEdit = false;
            this.formAction = '{{ route('users.store') }}';
            this.formData = {
                name: '', username: '', email: '', position: '', role_id: '', department_id: '', status: 'active'
            };
            this.modalOpen = true;
        },
        openEditModal(user) {
            this.isEdit = true;
            this.formAction = `/users/${user.user_id}`;
            this.formData = {
                name: user.name,
                username: user.username,
                email: user.email,
                position: user.position || '',
                role_id: user.role_id,
                department_id: user.department_id || '',
                status: user.status || 'active'
            };
            this.modalOpen = true;
        },
        closeModal() {
            this.modalOpen = false;
        }
    }
}
</script>
@endsection

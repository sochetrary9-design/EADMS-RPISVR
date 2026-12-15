@extends('layouts.admin')

@section('title', 'បង្កើតប្រវត្តិរូប')
@section('page-title', 'បង្កើតប្រវត្តិរូបមន្ត្រី')
@section('breadcrumb', 'EADMS / ប្រវត្តិរូបមន្ត្រី / បង្កើតថ្មី')

@section('content')
@php
    $unlinkedUsersJson = $usersWithoutProfile->map(fn ($u) => [
        'id'       => (string) $u->user_id,
        'name'     => (string) $u->name,
        'email'    => (string) $u->email,
        'username' => (string) ($u->username ?? ''),
    ])->values();

    $initialUserId    = (string) old('user_id', '');
    $initialStaffName = (string) old('staff_name', old('full_name_kh', ''));
@endphp

<div x-data="{
        existingUsers: @js($unlinkedUsersJson),
        selectedUserId: @js($initialUserId),
        selectedUserName: @js($initialUserId ? ($usersWithoutProfile->firstWhere('user_id', (int) $initialUserId)?->name ?? '') : ''),
        selectedUserEmail: @js($initialUserId ? ($usersWithoutProfile->firstWhere('user_id', (int) $initialUserId)?->email ?? '') : ''),
        staffName: @js($initialStaffName),
        dropdownOpen: false,
        get filteredUsers() {
            const q = this.staffName.trim().toLowerCase();
            if (!q) return this.existingUsers;
            return this.existingUsers.filter(u =>
                u.name.toLowerCase().includes(q) ||
                u.email.toLowerCase().includes(q) ||
                u.username.toLowerCase().includes(q)
            );
        },
        get isNewAccount() {
            return !this.selectedUserId;
        },
        pickUser(u) {
            this.selectedUserId = u.id;
            this.selectedUserName = u.name;
            this.selectedUserEmail = u.email;
            this.staffName = u.name;
            this.dropdownOpen = false;
            this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
        },
        clearPickedUser() {
            this.selectedUserId = '';
            this.selectedUserName = '';
            this.selectedUserEmail = '';
            this.staffName = '';
            this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
        },
        onNameInput() {
            if (this.selectedUserId && this.staffName.trim() !== this.selectedUserName.trim()) {
                this.selectedUserId = '';
                this.selectedUserName = '';
                this.selectedUserEmail = '';
            }
            this.dropdownOpen = this.existingUsers.length > 0;
            this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
        }
    }"
    class="max-w-4xl mx-auto flex flex-col gap-6">

    <x-page-header
        :title="__('បង្កើតប្រវត្តិរូបមន្ត្រី')"
        :subtitle="__('សូមបញ្ចូលឈ្មោះ អត្តលេខ និងផ្ទុកឯកសារសន្លឹកប្រវត្តិរូប PDF ដើម្បីទាញយកព័ត៌មានដោយស្វ័យប្រវត្តិ។')"
        :backUrl="route('profiles.index')"
    />

    <x-card-container :title="__('ព័ត៌មានលម្អិតប្រវត្តិរូប')" accent="teal">
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg text-red-700 font-khmer">
                <ul class="list-disc pl-5 m-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profiles.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
            @csrf
            <input type="hidden" name="user_id" :value="selectedUserId">

            {{-- ── Primary Info (Name + Employee ID) ── --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
                {{-- Unified Select Existing OR Type New Name Combobox --}}
                <div class="relative" @click.outside="dropdownOpen = false">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 font-khmer m-0">
                            {{ __('ឈ្មោះមន្ត្រី/គ្រូ *') }}
                        </label>
                        <template x-if="selectedUserId">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold font-khmer bg-blue-50 text-blue-700 border border-blue-200 dark:bg-blue-900/30 dark:text-blue-300 dark:border-blue-800">
                                <i data-lucide="link-2" class="w-3 h-3"></i>
                                {{ __('ភ្ជាប់គណនីមានស្រាប់') }}
                            </span>
                        </template>
                        <template x-if="isNewAccount && staffName.trim() !== ''">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold font-khmer bg-emerald-50 text-[#027658] border border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800">
                                <i data-lucide="user-plus" class="w-3 h-3"></i>
                                {{ __('បង្កើតគណនីថ្មីក្នុង Users') }}
                            </span>
                        </template>
                    </div>

                    <div class="relative">
                        <input type="text"
                               name="staff_name"
                               x-model="staffName"
                               @focus="if (existingUsers.length > 0) dropdownOpen = true"
                               @input="onNameInput()"
                               required
                               autocomplete="off"
                               placeholder="{{ $usersWithoutProfile->isNotEmpty() ? __('ជ្រើសរើសគណនី ឬ វាយឈ្មោះថ្មី (ឧ. រី សុចិត្រា)') : __('ឧ. រី សុចិត្រា') }}"
                               class="eadms-input w-full font-khmer pr-9">

                        <button type="button"
                                x-show="staffName !== '' || selectedUserId !== ''"
                                x-cloak
                                @click="clearPickedUser()"
                                title="{{ __('សម្អាត') }}"
                                class="absolute inset-y-0 right-2.5 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <p x-show="selectedUserId && selectedUserEmail" x-cloak class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 font-sans">
                        {{ __('គណនីដែលបានជ្រើសរើស៖') }} <span class="font-medium text-slate-700 dark:text-slate-200" x-text="selectedUserEmail"></span>
                    </p>

                    {{-- Searchable Dropdown List of Unlinked Users --}}
                    <div x-show="dropdownOpen && filteredUsers.length > 0"
                         x-cloak
                         class="absolute z-30 mt-1.5 w-full max-h-60 overflow-y-auto rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-lg py-1">
                        <div class="px-3 py-1.5 text-[11px] font-semibold text-slate-400 uppercase tracking-wide font-khmer border-b border-slate-100 dark:border-slate-700">
                            {{ __('គណនីដែលមិនទាន់មានប្រវត្តិរូប (ចុចដើម្បីជ្រើសរើស)') }}
                        </div>
                        <template x-for="u in filteredUsers" :key="u.id">
                            <button type="button"
                                    @click="pickUser(u)"
                                    class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 flex items-center justify-between gap-2 transition cursor-pointer">
                                <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 font-khmer truncate" x-text="u.name"></span>
                                <span class="text-xs text-slate-500 dark:text-slate-400 font-mono truncate" x-text="u.email"></span>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Employee Code --}}
                <div>
                    <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('អត្តលេខ *') }}</label>
                    <input type="text" name="employee_id" value="{{ old('employee_id') }}" required placeholder="ឧ. RPI001" class="eadms-input w-full font-mono">
                </div>
            </div>

            {{-- ── Department & Role (Shown automatically when creating a new user account) ── --}}
            <div x-show="isNewAccount" x-cloak class="flex flex-col gap-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('ផ្នែក / ការិយាល័យ *') }}</label>
                        <select name="department_id"
                                :required="isNewAccount"
                                :disabled="!isNewAccount"
                                class="eadms-input w-full font-khmer">
                            <option value="">{{ __('-- សូមជ្រើសរើស --') }}</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->department_id }}" {{ (string) old('department_id') === (string) $dept->department_id ? 'selected' : '' }}>
                                    {{ $dept->localized_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('តួនាទី') }}</label>
                        <select name="role_id"
                                :disabled="!isNewAccount"
                                class="eadms-input w-full font-khmer">
                            @foreach($roles as $role)
                                @php $selRole = old('role_id', $defaultRoleId); @endphp
                                <option value="{{ $role->role_id }}" {{ (string) $selRole === (string) $role->role_id ? 'selected' : '' }}>
                                    {{ $role->display_label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="p-3.5 rounded-xl bg-teal-50/70 dark:bg-teal-950/30 border border-teal-200 dark:border-teal-800/60 text-xs text-teal-800 dark:text-teal-200 font-khmer flex items-start gap-2.5">
                    <i data-lucide="info" class="w-4 h-4 shrink-0 mt-0.5"></i>
                    <span>{{ __('គណនីអ្នកប្រើប្រាស់នឹងត្រូវបានបង្កើតដោយស្វ័យប្រវត្តិក្នុង គ្រប់គ្រងអ្នកប្រើប្រាស់ ដោយប្រើអត្តលេខ (អក្សរតូច) ជា Username និងលេខសម្ងាត់លំនាំដើម 123456។') }}</span>
                </div>
            </div>

            {{-- ── Auto-Fill Helper Banner ── --}}
            <div class="p-3.5 sm:p-4 rounded-xl bg-emerald-50/80 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/60 text-xs sm:text-sm text-emerald-900 dark:text-emerald-200 font-khmer flex items-start gap-2.5">
                <i data-lucide="sparkles" class="w-4 h-4 text-[#027658] dark:text-emerald-400 shrink-0 mt-0.5"></i>
                <span>
                    {{ __('នៅពេលលោកអ្នកផ្ទុកឯកសារ PDF សន្លឹកប្រវត្តិរូប (CV / Profile Sheet) ប្រព័ន្ធនឹងទាញយកទិន្នន័យដោយស្វ័យប្រវត្តិ (ភេទ ថ្ងៃខែឆ្នាំកំណើត លេខទូរស័ព្ទ អ៊ីមែល ក្របខ័ណ្ឌការងារ មុខតំណែង កម្រិតវប្បធម៌ ជំនាញឯកទេស និងថ្ងៃចូលបម្រើការងារ) ពេលចុច រក្សាទុក។') }}
                </span>
            </div>

            @include('profiles.partials.upload-fields', [
                'avatarPrompt' => __('ជ្រើសរើសរូបភាព (JPG, PNG)'),
                'showCvUpload' => false,
            ])

            @include('profiles.partials.staff-documents-fields')

            {{-- ── Actions ── --}}
            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 dark:border-slate-700 pt-5 mt-2">
                <a href="{{ route('profiles.index') }}" class="btn-outline font-khmer min-h-[42px] px-6 py-2.5">{{ __('បោះបង់') }}</a>
                <button type="submit" class="btn-primary font-khmer min-h-[42px] px-6 sm:px-8 py-2.5 inline-flex items-center gap-2 cursor-pointer">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    {{ __('រក្សាទុក') }}
                </button>
            </div>

        </form>
    </x-card-container>
</div>
@endsection

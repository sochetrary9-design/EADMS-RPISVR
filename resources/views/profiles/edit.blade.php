@extends('layouts.admin')

@section('title', 'កែប្រែប្រវត្តិរូប')
@section('page-title', 'កែប្រែប្រវត្តិរូបមន្ត្រី')
@section('breadcrumb', 'EADMS / ប្រវត្តិរូបមន្ត្រី / កែប្រែ')

@section('content')
<div class="max-w-4xl mx-auto flex flex-col gap-6">

    <x-page-header 
        :title="__('កែប្រែព័ត៌មានលម្អិតប្រវត្តិរូប')" 
        :subtitle="'កំពុងកែប្រែ៖ ' . $user->name" 
        :backUrl="route('profiles.show', $user->user_id)" 
    />

    <x-card-container :title="__('ព័ត៌មានលម្អិតប្រវត្តិរូប')" accent="teal">
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg text-red-700 font-khmer">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profiles.update', $user->user_id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
            @csrf
            @method('PUT')

            {{-- ── Primary Info ── --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('ឈ្មោះមន្ត្រី') }}</label>
                    <input type="text" value="{{ $user->name }} ({{ $user->email }})" disabled class="eadms-input w-full bg-slate-100 dark:bg-slate-700/50 cursor-not-allowed">
                </div>
                
                <div>
                    <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('អត្តលេខ *') }}</label>
                    <input type="text" name="employee_id" value="{{ old('employee_id', $user->profile->employee_id ?? '') }}" required placeholder="ឧ. RPI-12345" class="eadms-input w-full font-mono">
                </div>
            </div>

            {{-- ── Personal Info ── --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('ភេទ *') }}</label>
                    <select name="gender" class="eadms-input w-full font-khmer" required>
                        <option value="male" {{ old('gender', $user->profile->gender ?? '') == 'male' ? 'selected' : '' }}>{{ __('ប្រុស (Male)') }}</option>
                        <option value="female" {{ old('gender', $user->profile->gender ?? '') == 'female' ? 'selected' : '' }}>{{ __('ស្រី (Female)') }}</option>
                    </select>
                </div>

                <div>
                    <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('ថ្ងៃខែឆ្នាំកំណើត') }}</label>
                    <input type="date" name="dob" value="{{ old('dob', $user->profile->dob?->format('Y-m-d')) }}" class="eadms-input w-full">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('លេខទូរស័ព្ទ') }}</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $user->profile->phone_number ?? '') }}" placeholder="012 345 678" class="eadms-input w-full font-mono">
                </div>

                <div>
                    <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('មុខតំណែងបច្ចុប្បន្ន') }}</label>
                    <input type="text" name="position" value="{{ old('position', $user->profile->position ?? '') }}" placeholder="ឧ. ប្រធានការិយាល័យ / សាស្ត្រាចារ្យ" class="eadms-input w-full font-khmer">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('កម្រិតវប្បធម៌') }}</label>
                    <input type="text" name="highest_degree" value="{{ old('highest_degree', $user->profile->highest_degree ?? '') }}" placeholder="ឧ. អនុបណ្ឌិត បច្ចេកវិទ្យាព័ត៌មាន" class="eadms-input w-full font-khmer">
                </div>
                <div>
                    <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('ជំនាញឯកទេស') }}</label>
                    <input type="text" name="specialization" value="{{ old('specialization', $user->profile->specialization ?? '') }}" placeholder="ឧ. វិស្វកម្មសូហ្វវែរ" class="eadms-input w-full font-khmer">
                </div>
                <div>
                    <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('ថ្ងៃចូលបម្រើការងារ') }}</label>
                    <input type="date" name="join_date" value="{{ old('join_date', $user->profile->join_date?->format('Y-m-d')) }}" class="eadms-input w-full">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('រូបថត (Avatar 4x6)') }}</label>
                    <div class="border-2 border-dashed border-slate-300 dark:border-slate-600 p-6 rounded-xl text-center bg-slate-50 dark:bg-slate-800/50 hover:bg-slate-100 dark:hover:bg-slate-700/60 relative overflow-hidden transition-colors cursor-pointer">
                        <input type="file" name="avatar" accept="image/jpeg, image/png" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
                        <i data-lucide="image" class="w-8 h-8 text-slate-400 mx-auto mb-2"></i>
                        <p class="text-sm text-slate-600 dark:text-slate-300 font-medium font-khmer">{{ __('ជ្រើសរើសរូបភាពថ្មី (បើចង់ប្តូរ)') }}</p>
                    </div>
                </div>
                <div>
                    <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('ឯកសារភ្ជាប់ (CV / សញ្ញាបត្រ)') }}</label>
                    <div class="border-2 border-dashed border-slate-300 dark:border-slate-600 p-6 rounded-xl text-center bg-slate-50 dark:bg-slate-800/50 hover:bg-slate-100 dark:hover:bg-slate-700/60 relative overflow-hidden transition-colors cursor-pointer">
                        <input type="file" name="cv_file" accept="application/pdf" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
                        <i data-lucide="file" class="w-8 h-8 text-slate-400 mx-auto mb-2"></i>
                        <p class="text-sm text-slate-600 dark:text-slate-300 font-medium font-khmer">{{ __('ជ្រើសរើសឯកសារថ្មី (PDF) (បើចង់ប្តូរ)') }}</p>
                    </div>
                </div>
            </div>

            {{-- ── Actions ── --}}
            <div class="flex justify-end gap-3 border-t border-slate-100 dark:border-slate-700 pt-5 mt-2">
                <a href="{{ route('profiles.show', $user->user_id) }}" class="btn-outline font-khmer px-6 py-2.5">{{ __('បោះបង់') }}</a>
                <button type="submit" class="btn-primary font-khmer px-8 py-2.5 inline-flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    {{ __('រក្សាទុកការកែប្រែ') }}
                </button>
            </div>

        </form>
    </x-card-container>
</div>
@endsection

@extends('layouts.admin')

@section('title', __('កែប្រែប្រភេទឯកសារ'))
@section('page-title', __('កែប្រែប្រភេទឯកសារ'))
@section('breadcrumb', 'EADMS / ' . __('ប្រភេទឯកសារ') . ' / ' . __('កែប្រែ'))

@section('content')
<div class="max-w-5xl mx-auto flex flex-col gap-6">

    <x-page-header
        :title="__('កែប្រែប្រភេទឯកសារ')"
        :subtitle="__('សូមកែប្រែព័ត៌មានប្រភេទឯកសារខាងក្រោម។')"
        :backUrl="route('categories.index')"
    />

    <x-card-container :title="__('ព័ត៌មានប្រភេទឯកសារ')" accent="teal">
        @if($errors->any())
            <div class="mb-5 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-xl font-khmer text-sm">
                <ul class="list-disc pl-5 m-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.update', $category->category_id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('categories.partials.form', ['category' => $category])
        </form>
    </x-card-container>

    @if(isset($existingCategories) && $existingCategories->isNotEmpty())
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 sm:p-5 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-[#172554] dark:text-slate-200 font-khmer mb-3 flex items-center gap-2">
                <i data-lucide="layers" class="w-4 h-4 text-[#027658]"></i>
                {{ __('ប្រភេទឯកសារផ្សេងទៀត (Other Categories)') }}
            </p>
            <div class="flex flex-wrap gap-2">
                @foreach($existingCategories as $cat)
                    @php $catColor = $cat->color ?: '#027658'; @endphp
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-khmer border"
                          style="background-color: {{ $catColor }}14; border-color: {{ $catColor }}44; color: {{ $catColor }};">
                        @if($cat->code)
                            <span class="font-mono font-bold uppercase">{{ $cat->code }}</span>
                            <span>•</span>
                        @endif
                        <span>{{ $cat->category_name }}</span>
                    </span>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection

@extends('layouts.admin')

@section('title', __('Edit Template'))
@section('page-title', __('Edit Template'))
@section('breadcrumb', 'EADMS / ' . __('Document Templates') . ' / ' . __('Edit'))

@section('content')
<style>
    .template-form-page .font-khmer-title {
        font-weight: 400 !important;
    }
</style>

<div class="template-form-page max-w-5xl mx-auto flex flex-col gap-6">

    <x-page-header
        :title="__('Edit Template')"
        :subtitle="__('អ្នកអាចកែប្រែចំណងជើង ក្រុមលិខិត ការភ្ជាប់ Studio និងការពិពណ៌នារបស់គំរូឯកសារ។')"
        :backUrl="route('document-templates.index')"
    />

    <x-card-container :title="__('ព័ត៌មានគំរូឯកសារ')" accent="teal">
        @if($errors->any())
            <div class="mb-5 p-4 bg-red-50 dark:bg-red-950/40 border-l-4 border-red-500 text-red-700 dark:text-red-300 rounded-xl font-khmer text-sm">
                <ul class="list-disc pl-5 m-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('document-templates.update', $documentTemplate) }}" method="POST">
            @csrf
            @method('PUT')
            @include('document-templates.partials.form', ['documentTemplate' => $documentTemplate])
        </form>
    </x-card-container>

    @if(isset($existingTemplates) && $existingTemplates->isNotEmpty())
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 sm:p-5 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-[#172554] dark:text-slate-200 font-khmer mb-3 flex items-center gap-2">
                <i data-lucide="files" class="w-4 h-4 text-[#027658]"></i>
                {{ __('គំរូឯកសារផ្សេងទៀត (Other Templates)') }}
            </p>
            <div class="flex flex-wrap gap-2">
                @foreach($existingTemplates as $tpl)
                    @php $tplColor = $tpl->category?->color ?: '#475569'; @endphp
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-khmer border"
                          style="background-color: {{ $tplColor }}12; border-color: {{ $tplColor }}3D; color: {{ $tplColor }};">
                        <span class="w-1.5 h-1.5 rounded-full {{ $tpl->studio_key ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                        <span>{{ $tpl->title }}</span>
                    </span>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection

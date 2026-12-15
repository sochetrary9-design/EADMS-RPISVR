@php
    $supportApprovalBox = $supportApprovalBox ?? false;
@endphp

{{-- Signatory & Dates (Lunar/Solar 12pt Siemreap; Signatory 12pt Muol Light) --}}
@if($supportApprovalBox)
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-12 gap-4 items-start">
        <div class="sm:col-span-6" x-show="form.request_mode === 'internal'">
            <div class="border border-slate-700 p-3 text-center min-h-[125px] flex flex-col justify-between">
                <div class="studio-font-muol" style="font-size: 11pt;" x-text="(form.approval_heading || '').trim() || 'ចំណាររបស់ថ្នាក់ដឹកនាំ'"></div>
                <div class="text-slate-600 mt-4 leading-relaxed" style="font-size: 10.5pt;">
                    <div>............................................................</div>
                    <div>............................................................</div>
                    <div class="mt-2">ថ្ងៃទី........ ខែ............ ឆ្នាំ២០២....</div>
                </div>
            </div>
        </div>
        <div :class="form.request_mode === 'internal' ? 'sm:col-span-6 text-center' : 'sm:col-span-12 flex justify-end'">
            <div :class="form.request_mode === 'internal' ? 'w-full text-center' : 'w-full sm:w-[62%] text-center'">
                <template x-if="(form.lunar_date || '').trim() !== ''">
                    <div class="sm:whitespace-nowrap break-words" style="font-size: 12pt;" x-text="form.lunar_date.trim()"></div>
                </template>
                <template x-if="(form.solar_date || '').trim() !== ''">
                    <div style="font-size: 12pt;" x-text="form.solar_date.trim()"></div>
                </template>
                <div class="studio-font-muol mt-1.5" style="font-size: 12pt;" x-text="(form.signatory || '').trim() || 'នាយកវិទ្យាស្ថាន'"></div>
            </div>
        </div>
    </div>
@else
    <div class="flex justify-end sm:pr-4 mt-6">
        <div class="w-full {{ $signatoryWidthClass ?? 'sm:w-[62%]' }} text-center">
            <template x-if="(form.lunar_date || '').trim() !== ''">
                <div class="sm:whitespace-nowrap break-words" style="font-size: 12pt;" x-text="form.lunar_date.trim()"></div>
            </template>
            <template x-if="(form.solar_date || '').trim() !== ''">
                <div style="font-size: 12pt;" x-text="form.solar_date.trim()"></div>
            </template>
            <div class="studio-font-muol mt-1.5 sm:whitespace-nowrap" style="font-size: 12pt;" x-text="(form.signatory || '').trim() || 'នាយកវិទ្យាស្ថាន'"></div>
        </div>
    </div>
@endif

{{-- Bottom-Left ចម្លងជូនៈ Block (9pt Muol Light heading + 9pt Siemreap items) --}}
<template x-if="form.include_copy_to">
    <div class="mt-6 text-left leading-[1.45]">
        <div class="studio-font-muol" style="font-size: 9pt;">{{ $copyHeading ?? 'ចម្លងជូនៈ' }}</div>
        <div class="pl-3">
            <template x-for="(line, idx) in normalizedCopyToLines()" :key="'cp-' + idx">
                <div style="font-size: 9pt;" x-text="line"></div>
            </template>
        </div>
    </div>
</template>

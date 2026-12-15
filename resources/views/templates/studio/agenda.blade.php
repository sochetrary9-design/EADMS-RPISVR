@extends('layouts.admin')

@section('title', __('Document Studio') . ' — ' . __('របៀបវារៈ'))
@section('page-title', __('Document Studio'))
@section('breadcrumb', 'EADMS / ' . __('Document Templates') . ' / ' . __('របៀបវារៈ'))

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Moul&family=Siemreap&display=swap" rel="stylesheet">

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

    .studio-left-card h2.font-khmer-title {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif !important;
        font-weight: 700 !important;
    }
    .studio-a4-sheet {
        font-family: 'Times New Roman', Times, 'Khmer OS Siemreap', serif !important;
        width: 100%;
        max-width: 794px;
        min-height: 1050px;
        padding: 28px 28px;
        background: #ffffff !important;
        color: #0f172a !important;
        box-sizing: border-box;
        overflow-wrap: break-word;
        font-size: 12.5px;
        line-height: 1.55;
    }
    .studio-a4-sheet * {
        color: #0f172a;
        font-family: 'Times New Roman', Times, 'Khmer OS Siemreap', 'Siemreap', serif !important;
    }
    .studio-a4-sheet .studio-font-siemreap {
        font-family: 'Times New Roman', Times, 'Khmer OS Siemreap', 'Siemreap', 'Noto Sans Khmer', serif !important;
    }
    .studio-a4-sheet .studio-font-muol {
        font-family: 'Times New Roman', Times, 'Khmer OS Muol Light', 'Moul', serif !important;
        font-weight: 400 !important;
        font-synthesis-weight: none;
    }
    .agenda-preview-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #000000;
        table-layout: fixed;
    }
    .agenda-preview-table th,
    .agenda-preview-table td {
        border: 1px solid #000000;
        padding: 6px 8px;
        vertical-align: middle;
        word-break: break-word;
    }
    @media (max-width: 639px) {
        .studio-a4-sheet {
            padding: 14px 12px;
            min-height: auto;
            font-size: 11.5px;
            line-height: 1.5;
        }
        .agenda-preview-table th,
        .agenda-preview-table td {
            padding: 4px 5px;
        }
    }
</style>

<div x-data="agendaStudio()" class="flex flex-col gap-5">

    {{-- ── Header Bar ── --}}
    <div class="studio-no-print">
        <x-page-header
            :title="__('ស្ទូឌីយ៉ូបង្កើតឯកសារ — របៀបវារៈ')"
            :subtitle="__('បំពេញទិន្នន័យខាងឆ្វេង ដើម្បីមើលគំរូ A4 ផ្ទាល់ខាងស្តាំ និងទាញយក Word (.docx) ឬចុះបញ្ជីចូល EADMS')"
            :backUrl="auth()->user()->hasRole('admin') ? route('document-templates.index') : route('documents.index')"
        />
    </div>

    @if(isset($errors) && $errors->any())
        <div class="studio-no-print p-4 bg-red-50 dark:bg-red-950/40 border-l-4 border-red-500 rounded-lg text-red-700 dark:text-red-300 font-khmer text-sm">
            <ul class="list-disc pl-5 m-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ── Split-Screen Workspace ── --}}
    <div class="flex flex-col xl:flex-row gap-6 items-start">

        {{-- ═══════════════════════════════════════════════════════════════ --}}
        {{-- LEFT PANEL (~45%): STRUCTURED EDITOR                           --}}
        {{-- ═══════════════════════════════════════════════════════════════ --}}
        <div class="studio-no-print w-full xl:w-[45%] flex flex-col gap-5 min-w-0">

            {{-- 1. Program Title & Dates --}}
            <x-card-container class="studio-left-card" :title="__('១. ចំណងជើងកម្មវិធី និងកាលបរិច្ឆេទ')" accent="teal">
                <div class="flex flex-col gap-3.5">
                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('ប្រធានបទ / ឈ្មោះកម្មវិធី') }} <span class="text-red-500">*</span>
                        </label>
                        <textarea x-model="form.topic"
                                  rows="2"
                                  placeholder="ឧ. ប្រជុំស្តីពី “ការបូកសរុបលទ្ធផលការងារប្រចាំខែកក្កដា និងទិសដៅបន្តខែសីហា ឆ្នាំ២០២៦”"
                                  class="eadms-input w-full text-xs font-khmer leading-relaxed"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('ថ្ងៃចន្ទគតិ') }}</label>
                            <input type="text"
                                   x-model="form.lunar_date"
                                   placeholder="ថ្ងៃពុធ ១០រោច ខែជេស្ឋ ឆ្នាំមមី អដ្ឋស័ក ព.ស ២៥៧០"
                                   class="eadms-input w-full text-xs font-khmer">
                        </div>
                        <div>
                            <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('ថ្ងៃសុរិយគតិ') }}</label>
                            <div class="flex gap-1.5">
                                <input type="text"
                                       x-model="form.solar_date"
                                       placeholder="ត្រូវនឹងថ្ងៃទី១០ ខែមិថុនា ឆ្នាំ២០២៦"
                                       class="eadms-input flex-1 text-xs font-khmer">
                                <input type="date"
                                       x-on:change="form.solar_date = 'ត្រូវនឹង' + toKhmerDate($event.target.value, false)"
                                       class="eadms-input w-10 px-1.5 text-xs cursor-pointer shrink-0"
                                       title="{{ __('Pick Date') }}">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                            {{ __('កំណត់សម្គាល់ខាងក្រោមតារាង') }}
                            <span class="font-normal text-slate-400">({{ __('Optional') }})</span>
                        </label>
                        <input type="text"
                               x-model="form.bottom_note"
                               placeholder="(កម្មវិធីនេះអាចប្រែប្រួលបានក្នុងករណីចាំបាច់)"
                               class="eadms-input w-full text-xs font-khmer">
                    </div>
                </div>
            </x-card-container>

            {{-- 2. Dynamic 3-Column Agenda Rows --}}
            <x-card-container class="studio-left-card" :title="__('២. តារាងរបៀបវារៈ (ម៉ោង | បរិយាយ | ផ្សេងៗ)')" accent="gold">
                <div class="flex flex-col gap-4">
                    {{-- Toolbar --}}
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-slate-600 dark:text-slate-300 font-khmer">
                            {{ __('ចំនួនជួរ៖') }}
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-teal-100 dark:bg-teal-900/50 text-teal-800 dark:text-teal-300 font-bold ml-1"
                                  x-text="toKhmerNum(items.length)"></span>
                        </span>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button"
                                    x-on:click="addAgendaRow()"
                                    class="btn-primary text-xs py-2 px-3 min-h-[38px] inline-flex items-center gap-1.5 font-khmer cursor-pointer">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                {{ __('បន្ថែមជួរដេក') }}
                            </button>
                            <button type="button"
                                    x-on:click="addSectionRow()"
                                    class="btn-outline text-xs py-2 px-3 min-h-[38px] inline-flex items-center gap-1.5 font-khmer cursor-pointer">
                                <i data-lucide="heading" class="w-3.5 h-3.5"></i>
                                {{ __('បន្ថែមវគ្គ (ព្រឹក/រសៀល)') }}
                            </button>
                        </div>
                    </div>

                    {{-- Rows List --}}
                    <div class="flex flex-col gap-2.5 max-h-[460px] overflow-y-auto pr-1">
                        <template x-if="items.length === 0">
                            <div class="p-5 text-center rounded-xl border border-dashed border-slate-300 dark:border-slate-600 text-slate-500 dark:text-slate-400 text-xs font-khmer">
                                {{ __('មិនទាន់មានជួររបៀបវារៈទេ។ សូមចុច "បន្ថែមជួរដេក" ឬ "បន្ថែមវគ្គ"។') }}
                            </div>
                        </template>

                        <template x-for="(row, index) in items" :key="row._uid">
                            <div class="p-3 rounded-xl border flex flex-col gap-2"
                                 :class="row.type === 'section'
                                     ? 'bg-teal-50/70 dark:bg-teal-950/30 border-teal-300 dark:border-teal-800'
                                     : 'bg-slate-50 dark:bg-slate-800/60 border-slate-200 dark:border-slate-700'">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold font-khmer truncate"
                                          :class="row.type === 'section' ? 'text-teal-700 dark:text-teal-300' : 'text-slate-700 dark:text-slate-200'"
                                          x-text="row.type === 'section'
                                              ? ('{{ __('ចំណងជើងវគ្គ') }}: ' + (row.description || '—'))
                                              : (toKhmerNum(index + 1) + '. ' + (row.time || '{{ __('ជួរបន្ទាប់ (គ្មានម៉ោង)') }}'))"></span>

                                    <div class="flex items-center gap-1 shrink-0">
                                        <button type="button"
                                                x-on:click="moveRow(index, -1)"
                                                :disabled="index === 0"
                                                class="p-1.5 rounded border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 disabled:opacity-40 cursor-pointer"
                                                title="{{ __('Move Up') }}">
                                            <i data-lucide="chevron-up" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <button type="button"
                                                x-on:click="moveRow(index, 1)"
                                                :disabled="index === items.length - 1"
                                                class="p-1.5 rounded border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 disabled:opacity-40 cursor-pointer"
                                                title="{{ __('Move Down') }}">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <button type="button"
                                                x-on:click="removeRow(index)"
                                                class="p-1.5 rounded border border-red-200 dark:border-red-900/60 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/50 cursor-pointer"
                                                title="{{ __('Remove') }}">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </div>
                                </div>

                                <template x-if="row.type === 'section'">
                                    <div>
                                        <input type="text"
                                               x-model="row.description"
                                               placeholder="ឧ. កម្មវិធីពេលព្រឹក / កម្មវិធីពេលរសៀល"
                                               class="eadms-input w-full text-xs py-1.5 px-2.5 font-khmer">
                                    </div>
                                </template>

                                <template x-if="row.type !== 'section'">
                                    <div class="grid grid-cols-12 gap-2">
                                        <div class="col-span-12 sm:col-span-5">
                                            <input type="text"
                                                   x-model="row.time"
                                                   placeholder="{{ __('ម៉ោង (ទុកទទេសម្រាប់ជួររង)') }}"
                                                   class="eadms-input w-full text-xs py-1.5 px-2.5 font-khmer">
                                        </div>
                                        <div class="col-span-12 sm:col-span-7">
                                            <input type="text"
                                                   x-model="row.remarks"
                                                   placeholder="{{ __('ផ្សេងៗ (ឧ. ការិ.រដ្ឋបាល)') }}"
                                                   class="eadms-input w-full text-xs py-1.5 px-2.5 font-khmer">
                                        </div>
                                        <div class="col-span-12">
                                            <div class="flex items-center justify-between gap-2 mb-1">
                                                <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 font-khmer">{{ __('បរិយាយ') }}</span>
                                                <button type="button"
                                                        x-on:click="toggleRowBold(index, $event.target.closest('.col-span-12').querySelector('textarea'))"
                                                        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded border border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-[11px] font-bold text-slate-800 dark:text-slate-100 cursor-pointer"
                                                        title="{{ __('Bold selected text') }}">
                                                    <span class="font-serif">B</span>
                                                    <span class="font-khmer font-medium">{{ __('ដិត') }}</span>
                                                </button>
                                            </div>
                                            <textarea x-model="row.description"
                                                      rows="2"
                                                      placeholder="{{ __('បរិយាយសកម្មភាព (អាចប្រើ **អក្សរដិត**)...') }}"
                                                      class="eadms-input w-full text-xs py-1.5 px-2.5 font-khmer leading-relaxed"></textarea>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </x-card-container>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════ --}}
        {{-- RIGHT PANEL (~55%): ACTION BAR + REAL-TIME A4 LIVE PREVIEW     --}}
        {{-- ═══════════════════════════════════════════════════════════════ --}}
        <div class="w-full xl:w-[55%] xl:sticky xl:top-20 flex flex-col gap-4 min-w-0">

            {{-- Output Action Buttons --}}
            <div class="studio-no-print bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl p-3.5 shadow-sm flex flex-wrap items-center justify-between gap-2.5">
                <span class="text-xs font-bold text-slate-600 dark:text-slate-300 font-khmer flex items-center gap-1.5">
                    <i data-lucide="eye" class="w-4 h-4 text-teal-600 dark:text-teal-400"></i>
                    {{ __('មើលគំរូ A4 ផ្ទាល់ (Live A4 Preview)') }}
                </span>

                <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                    <button type="button"
                            x-on:click="submitExportDocx()"
                            class="min-h-[40px] flex-1 sm:flex-initial justify-center inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold font-khmer bg-blue-600 hover:bg-blue-700 text-white shadow-xs transition-colors cursor-pointer">
                        <i data-lucide="file-down" class="w-4 h-4"></i>
                        {{ __('ទាញយក Word (.docx)') }}
                    </button>

                    @if($canSaveToEadms)
                    <button type="button"
                            x-on:click="openSaveModal()"
                            class="min-h-[40px] flex-1 sm:flex-initial justify-center inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold font-khmer bg-teal-600 hover:bg-teal-700 text-white shadow-xs transition-colors cursor-pointer">
                        <i data-lucide="folder-check" class="w-4 h-4"></i>
                        {{ __('រក្សាទុកចុះបញ្ជីចូល EADMS') }}
                    </button>
                    @endif
                </div>
            </div>

            {{-- Hidden Form for Export Word (.docx) --}}
            <form x-ref="exportForm" action="{{ route('document-templates.studio.agenda.export-docx') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="topic" :value="form.topic">
                <input type="hidden" name="lunar_date" :value="form.lunar_date">
                <input type="hidden" name="solar_date" :value="form.solar_date">
                <input type="hidden" name="bottom_note" :value="form.bottom_note">
                <input type="hidden" name="items_json" :value="JSON.stringify(items)">
            </form>

            {{-- A4 Live Preview Shell --}}
            <div class="studio-preview-shell bg-slate-200/80 dark:bg-slate-900/90 p-2 sm:p-5 rounded-2xl border border-slate-300 dark:border-slate-700 overflow-x-auto max-h-[82vh] overflow-y-auto flex flex-col gap-6">

                <div class="studio-a4-sheet shadow-xl mx-auto studio-font-siemreap">
                    {{-- 1. National Motto + Genuine Tacteing Ornament --}}
                    <div class="text-center mb-2">
                        <div class="studio-font-muol text-[13.5px] leading-[1.6]">ព្រះរាជាណាចក្រកម្ពុជា</div>
                        <div class="studio-font-siemreap font-normal text-[13.5px] leading-[1.6]">ជាតិ សាសនា ព្រះមហាក្សត្រ</div>
                        <div class="flex justify-center mt-1 mb-1">
                            <img src="{{ asset('images/tacteing-3.svg') }}"
                                 alt=""
                                 style="width: 24mm; height: auto;"
                                 class="select-none pointer-events-none">
                        </div>
                    </div>

                    {{-- Left-Aligned Ministry & Institute Block (No Logo) --}}
                    <div class="mb-3 text-left">
                        <div class="studio-font-muol text-[12px] leading-[1.65]">ក្រសួងការងារ និងបណ្តុះបណ្តាលវិជ្ជាជីវៈ</div>
                        <div class="studio-font-muol text-[12px] leading-[1.65]">វិទ្យាស្ថានពហុបច្ចេកទេសភូមិភាគតេជោសែនស្វាយរៀង</div>
                    </div>

                    {{-- 2. Program Title & Dates (Centered Khmer OS Muol Light) --}}
                    <div class="text-center mb-4">
                        <div class="studio-font-muol text-[13px] leading-[1.65]">កម្មវិធី</div>
                        <template x-if="form.topic.trim() !== ''">
                            <div class="studio-font-muol text-[12.5px] leading-[1.7] break-words mt-0.5" x-text="form.topic.trim()"></div>
                        </template>
                        <template x-if="form.lunar_date.trim() !== ''">
                            <div class="studio-font-muol text-[12.5px] leading-[1.65] mt-0.5" x-text="form.lunar_date.trim()"></div>
                        </template>
                        <template x-if="form.solar_date.trim() !== ''">
                            <div class="studio-font-muol text-[12.5px] leading-[1.65] mt-0.5" x-text="form.solar_date.trim()"></div>
                        </template>
                    </div>

                    {{-- 3. Dynamic 3-Column Agenda Table --}}
                    <table class="agenda-preview-table">
                        <thead>
                            <tr>
                                <th class="studio-font-muol text-[12.5px] text-center" style="width: 18%;">ម៉ោង</th>
                                <th class="studio-font-muol text-[12.5px] text-center" style="width: 62%;">បរិយាយ</th>
                                <th class="studio-font-muol text-[12.5px] text-center" style="width: 20%;">ផ្សេងៗ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-if="items.length === 0">
                                <tr>
                                    <td colspan="3" class="text-center text-slate-400 py-5">
                                        {{ __('មិនទាន់មានទិន្នន័យរបៀបវារៈ') }}
                                    </td>
                                </tr>
                            </template>

                            <template x-for="(row, idx) in items" :key="'ag-pv-' + row._uid">
                                <tr>
                                    <template x-if="row.type === 'section'">
                                        <td colspan="3" class="text-center text-[13px] py-2" x-text="row.description || ''"></td>
                                    </template>
                                    <template x-if="row.type !== 'section'">
                                        <td class="text-center text-[12px]" x-text="row.time || ''"></td>
                                    </template>
                                    <template x-if="row.type !== 'section'">
                                        <td class="text-left text-[12px]" x-html="renderInlineBoldHtml(row.description || '')"></td>
                                    </template>
                                    <template x-if="row.type !== 'section'">
                                        <td class="text-center text-[12px]" x-text="row.remarks || ''"></td>
                                    </template>
                                </tr>
                            </template>
                        </tbody>
                    </table>

                    {{-- 4. Bottom Italic Note --}}
                    <template x-if="form.bottom_note.trim() !== ''">
                        <div class="text-left italic text-[11.5px] mt-2.5 break-words" x-text="form.bottom_note.trim()"></div>
                    </template>
                </div>

            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    {{-- MODAL: SAVE & REGISTER INTO EADMS                                   --}}
    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    @if($canSaveToEadms)
    <div x-show="saveModalOpen"
         x-cloak
         class="studio-no-print fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-3 sm:p-4"
         x-on:keydown.escape.window="saveModalOpen = false">
        <form action="{{ route('document-templates.studio.agenda.save-to-eadms') }}"
              method="POST"
              x-on:click.away="saveModalOpen = false"
              class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
            @csrf
            <input type="hidden" name="topic" :value="form.topic">
            <input type="hidden" name="lunar_date" :value="form.lunar_date">
            <input type="hidden" name="solar_date" :value="form.solar_date">
            <input type="hidden" name="bottom_note" :value="form.bottom_note">
            <input type="hidden" name="items_json" :value="JSON.stringify(items)">

            <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                <h3 class="font-khmer-title font-bold text-base text-slate-900 dark:text-slate-100 m-0">
                    {{ __('រក្សាទុក និងចុះបញ្ជីចូល EADMS') }}
                </h3>
                <button type="button" x-on:click="saveModalOpen = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-5 flex flex-col gap-4">
                <div>
                    <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                        {{ __('លេខឯកសារ (Document No)') }}
                        <span class="font-normal text-slate-400">({{ __('ទុកទទេដើម្បីបង្កើតស្វ័យប្រវត្តិ') }})</span>
                    </label>
                    <input type="text" name="document_no" x-model="saveMeta.document_no" placeholder="ឧ. AGD-2026-001" class="eadms-input w-full text-xs">
                </div>

                <div>
                    <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">
                        {{ __('កម្មវត្ថុ / ចំណងជើងឯកសារ') }}
                    </label>
                    <input type="text" name="doc_title" x-model="saveMeta.doc_title" required class="eadms-input w-full text-xs font-khmer">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('ប្រភេទឯកសារ') }}</label>
                        <select name="category_id" required class="eadms-input w-full text-xs font-khmer">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->category_id }}" {{ (int) $cat->category_id === (int) $defaultCategoryId ? 'selected' : '' }}>
                                    {{ $cat->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('ការិយាល័យ / ដេប៉ាតឺម៉ង់') }}</label>
                        <select name="department_id" required class="eadms-input w-full text-xs font-khmer">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->department_id }}" {{ (int) $dept->department_id === (int) $defaultDepartmentId ? 'selected' : '' }}>
                                    {{ $dept->department_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 font-khmer">{{ __('កម្រិតសម្ងាត់') }}</label>
                    <select name="security_level" class="eadms-input w-full text-xs font-khmer">
                        <option value="normal" selected>{{ __('ធម្មតា') }}</option>
                        <option value="public">{{ __('សាធារណៈ') }}</option>
                        <option value="confidential">{{ __('ឯកជន') }}</option>
                        <option value="secret">{{ __('សម្ងាត់') }}</option>
                    </select>
                </div>
            </div>

            <div class="px-5 py-3.5 border-t border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/70">
                <button type="button" x-on:click="saveModalOpen = false" class="btn-outline text-xs py-2 px-4 font-khmer cursor-pointer">
                    {{ __('បោះបង់') }}
                </button>
                <button type="submit" class="btn-primary text-xs py-2 px-5 font-khmer inline-flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    {{ __('បង្កើត .docx & ចុះបញ្ជី') }}
                </button>
            </div>
        </form>
    </div>
    @endif
</div>

<script>
function agendaStudio() {
    const khDigits = ['០', '១', '២', '៣', '៤', '៥', '៦', '៧', '៨', '៩'];
    const khMonths = ['', 'មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'];

    return {
        uidSeq: 10,
        saveModalOpen: false,

        form: {
            topic: 'ប្រជុំស្តីពី “ការបូកសរុបលទ្ធផលការងារប្រចាំខែកក្កដា និងទិសដៅបន្តខែសីហា ឆ្នាំ២០២៦”',
            lunar_date: 'ថ្ងៃពុធ ១០រោច ខែជេស្ឋ ឆ្នាំមមី អដ្ឋស័ក ព.ស ២៥៧០',
            solar_date: 'ត្រូវនឹង' + @json($todayTravel),
            bottom_note: '(កម្មវិធីនេះអាចប្រែប្រួលបានក្នុងករណីចាំបាច់)',
        },

        items: [
            { _uid: 1, type: 'section', time: '', description: 'កម្មវិធីពេលរសៀល', remarks: '' },
            { _uid: 2, type: 'item', time: '១:០០ - ១:៣០នាទី', description: 'ចុះឈ្មោះ សមាជិក ចូលរួម', remarks: 'ការិ.រដ្ឋបាល' },
            { _uid: 3, type: 'item', time: '', description: 'គណៈអធិបតីអញ្ជើញដល់', remarks: 'ការិ.រដ្ឋបាល' },
            { _uid: 4, type: 'item', time: '១:៣០ - ១:៤៥នាទី', description: 'ចាប់ផ្តើមកម្មវិធី', remarks: '' },
            { _uid: 5, type: 'item', time: '', description: 'គោរពទង់ជាតិនៃព្រះរាជាណាចក្រកម្ពុជា', remarks: '' },
            { _uid: 6, type: 'item', time: '', description: 'របាយការណ៍សង្ខេប **លោក មុត ចិន្តា នាយកវិទ្យាស្ថាន**', remarks: 'លោក មុត ចិន្តា' },
            { _uid: 7, type: 'item', time: '៥:១៥នាទី', description: 'បិទកម្មវិធី', remarks: '' },
        ],

        saveMeta: {
            document_no: '',
            doc_title: '',
        },

        toKhmerNum(val) {
            return String(val ?? '').replace(/[0-9]/g, d => khDigits[Number(d)] ?? d);
        },

        toKhmerDate(isoDate, withProvince = false) {
            if (!isoDate) return '';
            const parts = isoDate.split('-');
            if (parts.length !== 3) return isoDate;
            const y = this.toKhmerNum(parseInt(parts[0], 10));
            const m = khMonths[parseInt(parts[1], 10)] || '';
            const d = this.toKhmerNum(parseInt(parts[2], 10));
            return (withProvince ? 'ស្វាយរៀង ' : '') + `ថ្ងៃទី${d} ខែ${m} ឆ្នាំ${y}`;
        },

        escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        },

        renderInlineBoldHtml(text) {
            const raw = String(text ?? '');
            if (!raw) return '';
            const regex = /(\*\*[^*\r\n]+?\*\*)/g;
            let html = '';
            let lastIndex = 0;
            let match;
            while ((match = regex.exec(raw)) !== null) {
                if (match.index > lastIndex) {
                    html += this.escapeHtml(raw.slice(lastIndex, match.index));
                }
                html += '<strong>' + this.escapeHtml(match[0].slice(2, -2)) + '</strong>';
                lastIndex = regex.lastIndex;
            }
            if (lastIndex < raw.length) {
                html += this.escapeHtml(raw.slice(lastIndex));
            }
            return html.replace(/\r?\n/g, '<br>');
        },

        toggleRowBold(index, textareaEl) {
            if (!textareaEl || !this.items[index]) return;
            const value = String(this.items[index].description ?? '');
            const start = textareaEl.selectionStart ?? value.length;
            const end = textareaEl.selectionEnd ?? value.length;

            if (start === end) {
                const placeholder = '**អក្សរដិត**';
                this.items[index].description = value.slice(0, start) + placeholder + value.slice(end);
                this.$nextTick(() => {
                    textareaEl.focus();
                    textareaEl.setSelectionRange(start + 2, start + placeholder.length - 2);
                });
                return;
            }

            const selected = value.slice(start, end);
            const isWrapped = selected.length >= 4 && selected.startsWith('**') && selected.endsWith('**');
            const replacement = isWrapped ? selected.slice(2, -2) : `**${selected}**`;

            this.items[index].description = value.slice(0, start) + replacement + value.slice(end);
            this.$nextTick(() => {
                textareaEl.focus();
                textareaEl.setSelectionRange(start, start + replacement.length);
            });
        },

        refreshIcons() {
            this.$nextTick(() => {
                if (window.lucide) window.lucide.createIcons();
            });
        },

        addAgendaRow() {
            this.uidSeq++;
            this.items.push({
                _uid: Date.now() + this.uidSeq,
                type: 'item',
                time: '',
                description: '',
                remarks: '',
            });
            this.refreshIcons();
        },

        addSectionRow() {
            this.uidSeq++;
            this.items.push({
                _uid: Date.now() + this.uidSeq,
                type: 'section',
                time: '',
                description: 'កម្មវិធីពេលព្រឹក',
                remarks: '',
            });
            this.refreshIcons();
        },

        moveRow(index, delta) {
            const target = index + delta;
            if (target < 0 || target >= this.items.length) return;
            const item = this.items.splice(index, 1)[0];
            this.items.splice(target, 0, item);
            this.refreshIcons();
        },

        removeRow(index) {
            this.items.splice(index, 1);
            this.refreshIcons();
        },

        validateBeforeSubmit() {
            const validItems = this.items.filter(r => (r.description || '').trim() !== '' || (r.time || '').trim() !== '');
            if (!(this.form.topic || '').trim()) {
                alert(@json(__('សូមបញ្ចូលប្រធានបទ / ឈ្មោះកម្មវិធីជាមុនសិន។')));
                return false;
            }
            if (validItems.length === 0) {
                alert(@json(__('សូមបញ្ចូលជួររបៀបវារៈយ៉ាងហោចណាស់ ១ ជួរ។')));
                return false;
            }
            return true;
        },

        submitExportDocx() {
            if (!this.validateBeforeSubmit()) return;
            this.$refs.exportForm.submit();
        },

        openSaveModal() {
            if (!this.validateBeforeSubmit()) return;
            const topicSnippet = (this.form.topic || '').trim().slice(0, 100);
            this.saveMeta.doc_title = 'របៀបវារៈ — ' + topicSnippet;
            this.saveModalOpen = true;
            this.refreshIcons();
        },
    };
}
</script>
@endsection

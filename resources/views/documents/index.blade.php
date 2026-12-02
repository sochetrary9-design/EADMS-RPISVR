@extends('layouts.admin')

@section('title', __('បញ្ជីឯកសារ'))
@section('page-title', __('ឯកសារ'))
@section('breadcrumb', 'EADMS / ' . __('ឯកសារទាំងអស់'))

@section('content')
<div class="flex flex-col gap-6">

    {{-- ── Header ─────────────────────────────────────────────────── --}}
    <x-page-header :title="__('បញ្ជីឯកសារទាំងអស់')">
        <x-slot:subtitle>
            {{ __('សរុប') }} <span class="font-semibold text-slate-700">{{ $documents->total() }}</span> {{ __('ឯកសារត្រូវបានរកឃើញ') }}
        </x-slot:subtitle>

        <x-slot:actions>
            @if(auth()->user()->hasRole(['admin', 'head_dept', 'admin_staff', 'staff']))
                <a href="{{ route('documents.create') }}" class="btn-primary font-khmer inline-flex items-center gap-2 shadow-sm hover:shadow transition-all">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    {{ __('ចុះបញ្ជីឯកសារថ្មី') }}
                </a>
            @endif
        </x-slot:actions>
    </x-page-header>

    {{-- ── Search & Filters ──────────────────────────────────────── --}}
    <div class="bg-primary rounded-xl shadow-md border border-emerald-900/30 p-5 transition-colors duration-200 text-white">
        <form action="{{ route('documents.index') }}" method="GET">
            <div class="flex flex-wrap items-end gap-3">
                
                {{-- Search --}}
                <div class="flex-grow min-w-[200px]">
                    <label class="block text-base leading-relaxed font-semibold text-white font-khmer mb-1.5">{{ __('ស្វែងរក') }}</label>
                    <div class="relative">
                        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 w-4 h-4"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="{{ __('លេខឯកសារ ឬ កម្មវត្ថុ...') }}"
                               class="w-full rounded-lg border border-emerald-700/60 bg-white text-slate-900 placeholder:text-slate-400 px-4 py-3.5 pl-11 focus:outline-none focus:ring-2 focus:ring-emerald-400 transition-all font-khmer text-base leading-relaxed">
                    </div>
                </div>

                {{-- Category --}}
                <div class="w-full sm:w-auto min-w-[160px]">
                    <label class="block text-base leading-relaxed font-semibold text-white font-khmer mb-1.5">{{ __('ប្រភេទឯកសារ') }}</label>
                    <select name="category_id" class="w-full rounded-lg border border-emerald-700/60 bg-white text-slate-900 px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-emerald-400 transition-all font-khmer text-base leading-relaxed">
                        <option value="">{{ __('គ្រប់ប្រភេទ') }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->category_id }}" {{ request('category_id') == $cat->category_id ? 'selected' : '' }}>
                                {{ $cat->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Department --}}
                <div class="w-full sm:w-auto min-w-[180px]">
                    <label class="block text-base leading-relaxed font-semibold text-white font-khmer mb-1.5">{{ __('ការិយាល័យ/ដេប៉ាតឺម៉ង់') }}</label>
                    <select name="department_id" class="w-full rounded-lg border border-emerald-700/60 bg-white text-slate-900 px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-emerald-400 transition-all font-khmer text-base leading-relaxed">
                        <option value="">{{ __('គ្រប់ការិយាល័យ') }}</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->department_id }}" {{ request('department_id') == $dept->department_id ? 'selected' : '' }}>
                                {{ $dept->department_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status --}}
                <div class="w-full sm:w-auto min-w-[150px]">
                    <label class="block text-base leading-relaxed font-semibold text-white font-khmer mb-1.5">{{ __('ស្ថានភាព') }}</label>
                    <select name="status" class="w-full rounded-lg border border-emerald-700/60 bg-white text-slate-900 px-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-emerald-400 transition-all font-khmer text-base leading-relaxed">
                        <option value="">{{ __('គ្រប់ស្ថានភាព') }}</option>
                        <option value="draft"          {{ request('status') == 'draft'          ? 'selected' : '' }}>{{ __('សេចក្ដីព្រាង') }}</option>
                        <option value="pending_review" {{ request('status') == 'pending_review' ? 'selected' : '' }}>{{ __('រង់ចាំពិនិត្យ') }}</option>
                        <option value="approved"       {{ request('status') == 'approved'       ? 'selected' : '' }}>{{ __('អនុម័ត') }}</option>
                        <option value="rejected"       {{ request('status') == 'rejected'       ? 'selected' : '' }}>{{ __('បដិសេធ') }}</option>
                        <option value="archived"       {{ request('status') == 'archived'       ? 'selected' : '' }}>{{ __('បណ្ណាសារ') }}</option>
                    </select>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2 h-full items-end mt-[28px]">
                    <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold shadow-md px-5 py-3.5 font-khmer text-base leading-relaxed transition-all duration-200">
                        <i data-lucide="search" class="w-4 h-4"></i>
                        {{ __('ស្វែងរក') }}
                    </button>
                    @if(request()->hasAny(['search','category_id','department_id','status']))
                        <a href="{{ route('documents.index') }}" class="inline-flex items-center justify-center px-4 py-3.5 rounded-lg border border-white/40 text-white hover:bg-white/10 transition-all duration-200">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- ── Documents Table ───────────────────────────────────────── --}}
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden transition-colors duration-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left font-khmer">
                <thead class="bg-primary border-b border-emerald-900/40 text-white">
                    <tr>
                        <th class="px-4 py-3.5 font-bold whitespace-nowrap text-base leading-relaxed text-white">{{ __('លេខឯកសារ') }}</th>
                        <th class="px-4 py-3.5 font-bold w-1/3 max-w-md text-base leading-relaxed text-white">{{ __('កម្មវត្ថុ / ចំណងជើង') }}</th>
                        <th class="px-4 py-3.5 font-bold whitespace-nowrap text-base leading-relaxed text-white">{{ __('ប្រភេទ') }}</th>
                        <th class="px-4 py-3.5 font-bold whitespace-nowrap text-base leading-relaxed text-white">{{ __('ការិយាល័យ') }}</th>
                        <th class="px-4 py-3.5 font-bold whitespace-nowrap text-base leading-relaxed text-white">{{ __('ឯកសារ') }}</th>
                        <th class="px-4 py-3.5 font-bold whitespace-nowrap text-base leading-relaxed text-white">{{ __('ស្ថានភាព') }}</th>
                        <th class="px-4 py-3.5 font-bold text-center whitespace-nowrap text-base leading-relaxed text-white">{{ __('កាលបរិច្ឆេទ') }}</th>
                        <th class="px-4 py-3.5 font-bold text-center whitespace-nowrap text-base leading-relaxed text-white">{{ __('សកម្មភាព') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                    @forelse($documents as $doc)
                    <tr class="transition-colors duration-150 border-b border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700">
                        
                        {{-- Document Number --}}
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <a href="{{ route('documents.show', $doc->document_id) }}"
                               class="font-bold text-slate-900 dark:text-slate-100 hover:text-blue-600 dark:hover:text-blue-400 font-mono text-base leading-relaxed transition-colors">
                                {{ $doc->document_no }}
                            </a>
                        </td>

                        {{-- Title --}}
                        <td class="px-4 py-3.5 w-1/3 max-w-md">
                            <p class="font-bold text-slate-900 dark:text-slate-200 truncate max-w-xs md:max-w-md inline-block text-base leading-relaxed" title="{{ $doc->title }}">
                                {{ $doc->title }}
                            </p>
                            @if($doc->description)
                                <p class="text-sm text-slate-600 dark:text-slate-300 truncate max-w-xs md:max-w-md mt-1" title="{{ $doc->description }}">
                                    {{ $doc->description }}
                                </p>
                            @endif
                        </td>

                        {{-- Category --}}
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            @if($doc->category)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-semibold" style="background-color: {{ $doc->category->color }}15; color: {{ $doc->category->color }}; border: 1px solid {{ $doc->category->color }}40;">
                                    {{ $doc->category->category_name }}
                                </span>
                            @else
                                <span class="text-slate-500 dark:text-slate-400 font-medium text-base leading-relaxed">—</span>
                            @endif
                        </td>

                        {{-- Department --}}
                        <td class="px-4 py-3.5 whitespace-nowrap text-base leading-relaxed text-slate-700 dark:text-slate-200 font-medium">
                            {{ $doc->department?->department_name ?? '—' }}
                        </td>

                        {{-- Files --}}
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            @if($doc->files_count > 0)
                                @php $primaryFile = $doc->files->first(); @endphp
                                @if($primaryFile)
                                    <a href="{{ Storage::url($primaryFile->file_path) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 text-sm leading-relaxed font-semibold text-teal-600 dark:text-teal-400 hover:text-teal-700 dark:hover:text-teal-300 transition-colors">
                                        <i data-lucide="paperclip" class="w-4 h-4"></i>
                                        {{ $doc->files_count }} {{ __('ឯកសារ') }}
                                    </a>
                                @endif
                            @else
                                <span class="text-sm leading-relaxed text-slate-500 dark:text-slate-400 font-medium">{{ __('គ្មាន') }}</span>
                            @endif
                        </td>

                        {{-- Status --}}
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            @php
                                $statusConfig = [
                                    'draft'          => ['label' => __('សេចក្ដីព្រាង'), 'bg' => 'bg-slate-100 dark:bg-slate-800', 'text' => 'text-slate-600 dark:text-slate-300', 'border' => 'border-slate-200 dark:border-slate-600'],
                                    'pending_review' => ['label' => __('រង់ចាំពិនិត្យ'), 'bg' => 'bg-amber-50 dark:bg-amber-900/30', 'text' => 'text-amber-600 dark:text-amber-400', 'border' => 'border-amber-200 dark:border-amber-700/50'],
                                    'approved'       => ['label' => __('អនុម័ត'),        'bg' => 'bg-emerald-50 dark:bg-emerald-900/30', 'text' => 'text-emerald-600 dark:text-emerald-400', 'border' => 'border-emerald-200 dark:border-emerald-700/50'],
                                    'rejected'       => ['label' => __('បដិសេធ'),        'bg' => 'bg-rose-50 dark:bg-rose-900/30', 'text' => 'text-rose-600 dark:text-rose-400', 'border' => 'border-rose-200 dark:border-rose-700/50'],
                                    'archived'       => ['label' => __('បណ្ណាសារ'),      'bg' => 'bg-purple-50 dark:bg-purple-900/30', 'text' => 'text-purple-600 dark:text-purple-400', 'border' => 'border-purple-200 dark:border-purple-700/50'],
                                ];
                                $sc = $statusConfig[$doc->status] ?? ['label' => $doc->status, 'bg' => 'bg-slate-100 dark:bg-slate-800', 'text' => 'text-slate-600 dark:text-slate-300', 'border' => 'border-slate-200 dark:border-slate-600'];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold border {{ $sc['bg'] }} {{ $sc['text'] }} {{ $sc['border'] }}">
                                {{ $sc['label'] }}
                            </span>
                        </td>

                        {{-- Date --}}
                        <td class="px-4 py-3.5 whitespace-nowrap text-center text-base leading-relaxed font-mono text-slate-600 dark:text-slate-300 font-medium">
                            {{ $doc->issue_date?->format('d/m/Y') ?? $doc->created_at->format('d/m/Y') }}
                        </td>

                        {{-- Actions --}}
                        <td class="px-4 py-3.5 whitespace-nowrap text-center">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                <a href="{{ route('documents.show', $doc->document_id) }}"
                                   class="inline-flex items-center justify-center w-10 h-10 rounded-lg transition-all duration-200 bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-900/30 dark:text-blue-400" title="{{ __('មើលព័ត៌មាន') }}">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('documents.edit', $doc->document_id) }}"
                                   class="inline-flex items-center justify-center w-10 h-10 rounded-lg transition-all duration-200 bg-amber-50 text-amber-600 hover:bg-amber-100 dark:bg-amber-900/30 dark:text-amber-400" title="{{ __('កែប្រែ') }}">
                                    <i data-lucide="edit" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('documents.destroy', $doc->document_id) }}" method="POST"
                                      onsubmit="return confirm('{{ __('តើអ្នកពិតជាចង់លុបឯកសារ «:doc» មែនទេ?', ['doc' => $doc->document_no]) }}');" class="inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center w-10 h-10 rounded-lg transition-all duration-200 bg-rose-50 text-rose-600 hover:bg-rose-100 dark:bg-rose-900/30 dark:text-rose-400" title="{{ __('លុប') }}">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-16 text-center">
                            <i data-lucide="file-x" class="w-14 h-14 mx-auto mb-4 text-slate-300 dark:text-slate-600"></i>
                            <p class="text-slate-600 dark:text-slate-300 font-medium font-khmer text-lg leading-relaxed">
                                @if(request()->hasAny(['search','category_id','department_id','status']))
                                    {{ __('មិនរកឃើញឯកសារដែលត្រូវនឹងលក្ខខណ្ឌស្វែងរកទេ') }}
                                @else
                                    {{ __('មិនទាន់មានឯកសារចុះបញ្ជីនៅឡើយទេ') }}
                                @endif
                            </p>
                            <a href="{{ route('documents.create') }}" class="inline-block mt-4 text-teal-600 dark:text-teal-400 font-semibold hover:underline font-khmer text-base">
                                {{ __('+ ចុះបញ្ជីឯកសារដំបូង') }}
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($documents->hasPages())
        <div class="px-4 py-4 border-t border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-base leading-relaxed text-slate-600 dark:text-slate-300 font-medium font-khmer">
                {{ __('បង្ហាញ') }} <span class="font-bold text-slate-900 dark:text-slate-200">{{ $documents->firstItem() }}</span> {{ __('ដល់') }} <span class="font-bold text-slate-900 dark:text-slate-200">{{ $documents->lastItem() }}</span> {{ __('នៃ') }} <span class="font-bold text-slate-900 dark:text-slate-200">{{ $documents->total() }}</span> {{ __('ឯកសារ') }}
            </p>
            <div class="font-inter">
                {{ $documents->links() }}
            </div>
        </div>
        @endif
    </div>

</div>

@endsection
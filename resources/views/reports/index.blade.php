@extends('layouts.admin')

@section('title', __('របាយការណ៍ (Reports)'))
@section('page-title', __('របាយការណ៍ និងស្ថិតិ'))
@section('breadcrumb', 'EADMS / ' . __('របាយការណ៍'))

@section('content')
<div class="flex flex-col gap-6">

    {{-- ── Header ── --}}
    <x-page-header :title="__('របាយការណ៍ និងស្ថិតិ')" :subtitle="__('ស្ថិតិឯកសារតាមកាលបរិច្ឆេទ ការិយាល័យ និងប្រភេទ')">
        <x-slot:actions>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('reports.export', request()->query()) }}"
                   class="btn-outline inline-flex items-center gap-2 font-khmer shadow-sm hover:shadow transition-all"
                   title="{{ __('Export CSV / Excel') }}">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    {{ __('Export CSV / Excel') }}
                </a>
                <button type="button" onclick="window.print()" class="btn-primary inline-flex items-center gap-2 font-khmer shadow-sm hover:shadow transition-all" title="{{ __('បោះពុម្ព (Print)') }}">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    {{ __('បោះពុម្ព (Print)') }}
                </button>
            </div>
        </x-slot:actions>
    </x-page-header>

    @if($errors->any())
        <div class="p-4 bg-red-50 dark:bg-red-950/40 border-l-4 border-red-500 rounded-lg text-red-700 dark:text-red-300 font-khmer text-sm">
            <ul class="list-disc pl-5 m-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ── Filter Form ── --}}
    <x-card-container :title="__('ជ្រើសរើសលក្ខខណ្ឌ (Filters)')" accent="teal">
        <form action="{{ route('reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
            <div>
                <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1 font-khmer">{{ __('ចាប់ពីថ្ងៃ') }}</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="eadms-input w-full">
            </div>

            <div>
                <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1 font-khmer">{{ __('ដល់ថ្ងៃ') }}</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="eadms-input w-full">
            </div>

            <div>
                <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1 font-khmer">{{ __('Office / Department') }}</label>
                <select name="department_id" class="eadms-input w-full font-khmer">
                    <option value="">{{ __('-- ទាំងអស់ --') }}</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->department_id }}" {{ request('department_id') == $dept->department_id ? 'selected' : '' }}>
                            {{ __($dept->department_name) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1 font-khmer">{{ __('ប្រភេទឯកសារ') }}</label>
                <select name="category_id" class="eadms-input w-full font-khmer">
                    <option value="">{{ __('-- ទាំងអស់ --') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->category_id }}" {{ request('category_id') == $cat->category_id ? 'selected' : '' }}>
                            {{ __($cat->category_name) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1 font-khmer">{{ __('ស្ថានភាព') }}</label>
                <select name="status" class="eadms-input w-full font-khmer">
                    <option value="">{{ __('-- ទាំងអស់ --') }}</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>{{ __('សេចក្ដីព្រាង') }}</option>
                    <option value="pending_review" {{ request('status') === 'pending_review' ? 'selected' : '' }}>{{ __('រង់ចាំពិនិត្យ') }}</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>{{ __('អនុម័ត') }}</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>{{ __('បដិសេធ') }}</option>
                    <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>{{ __('បណ្ណាសារ') }}</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn-primary flex-1 justify-center inline-flex items-center gap-1.5 font-khmer py-2.5">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                    {{ __('ចម្រាញ់') }}
                </button>
                <a href="{{ route('reports.index') }}" class="btn-outline px-3 py-2.5 flex items-center justify-center" title="{{ __('កំណត់ឡើងវិញ (Reset)') }}">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                </a>
            </div>
        </form>
    </x-card-container>

    {{-- ── Summary Metrics ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
        <div class="stat-card bg-white dark:bg-slate-800 rounded-xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm border-l-4 border-l-blue-500">
            <p class="text-sm text-slate-600 dark:text-slate-400 font-bold mb-1 font-khmer">{{ __('ឯកសារសរុប') }}</p>
            <p class="text-3xl font-extrabold text-slate-900 dark:text-slate-100 font-mono">{{ number_format($totalDocs) }}</p>
        </div>
        <div class="stat-card bg-white dark:bg-slate-800 rounded-xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm border-l-4 border-l-green-500">
            <p class="text-sm text-slate-600 dark:text-slate-400 font-bold mb-1 font-khmer">{{ __('ឯកភាព/អនុម័តរួច') }}</p>
            <p class="text-3xl font-extrabold text-green-600 dark:text-green-400 font-mono">{{ number_format($approvedDocs) }}</p>
        </div>
        <div class="stat-card bg-white dark:bg-slate-800 rounded-xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm border-l-4 border-l-amber-500">
            <p class="text-sm text-slate-600 dark:text-slate-400 font-bold mb-1 font-khmer">{{ __('កំពុងរង់ចាំ / ដំណើរការ') }}</p>
            <p class="text-3xl font-extrabold text-amber-600 dark:text-amber-400 font-mono">{{ number_format($pendingDocs) }}</p>
        </div>
        <div class="stat-card bg-white dark:bg-slate-800 rounded-xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm border-l-4 border-l-red-500">
            <p class="text-sm text-slate-600 dark:text-slate-400 font-bold mb-1 font-khmer">{{ __('បដិសេធ') }}</p>
            <p class="text-3xl font-extrabold text-red-600 dark:text-red-400 font-mono">{{ number_format($rejectedDocs) }}</p>
        </div>
    </div>

    {{-- ── Breakdowns ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- By Department --}}
        <x-card-container :title="__('តាមការិយាល័យ/ផ្នែក')" accent="blue">
            <div class="overflow-x-auto">
                <table class="eadms-table font-khmer w-full">
                    <thead>
                        <tr>
                            <th class="text-left">{{ __('ឈ្មោះផ្នែក') }}</th>
                            <th class="text-right">{{ __('ចំនួនឯកសារ') }}</th>
                            <th class="text-right">{{ __('ភាគរយ') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($deptBreakdown as $row)
                        @php $pct = $totalDocs > 0 ? round(($row->count / $totalDocs) * 100, 1) : 0; @endphp
                        <tr>
                            <td class="font-bold text-slate-900 dark:text-slate-100">{{ $row->department ? __($row->department->department_name) : __('គ្មានផ្នែក') }}</td>
                            <td class="text-right font-mono font-bold text-slate-900 dark:text-slate-100">{{ number_format($row->count) }}</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <span class="font-mono text-xs font-semibold text-slate-600 dark:text-slate-400">{{ $pct }}%</span>
                                    <div class="w-16 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                                        <div class="h-full bg-blue-500" style="width: {{ $pct }}%;"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-slate-500 dark:text-slate-400 font-medium py-6">{{ __('គ្មានទិន្នន័យ') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card-container>

        {{-- By Category --}}
        <x-card-container :title="__('តាមប្រភេទឯកសារ')" accent="purple">
            <div class="overflow-x-auto">
                <table class="eadms-table font-khmer w-full">
                    <thead>
                        <tr>
                            <th class="text-left">{{ __('ប្រភេទ') }}</th>
                            <th class="text-right">{{ __('ចំនួនឯកសារ') }}</th>
                            <th class="text-right">{{ __('ភាគរយ') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categoryBreakdown as $row)
                        @php $pct = $totalDocs > 0 ? round(($row->count / $totalDocs) * 100, 1) : 0; @endphp
                        <tr>
                            <td class="font-bold text-slate-900 dark:text-slate-100">
                                <span class="inline-block w-3 h-3 rounded-full mr-2 align-middle" style="background: {{ $row->category?->color ?? '#94A3B8' }};"></span>
                                {{ $row->category ? __($row->category->category_name) : __('គ្មានប្រភេទ') }}
                            </td>
                            <td class="text-right font-mono font-bold text-slate-900 dark:text-slate-100">{{ number_format($row->count) }}</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <span class="font-mono text-xs font-semibold text-slate-600 dark:text-slate-400">{{ $pct }}%</span>
                                    <div class="w-16 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                                        <div class="h-full" style="width: {{ $pct }}%; background: {{ $row->category?->color ?? '#8B5CF6' }};"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-slate-500 dark:text-slate-400 font-medium py-6">{{ __('គ្មានទិន្នន័យ') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card-container>

    </div>

</div>

<style>
    @media print {
        html, body {
            background: #ffffff !important;
            color: #0f172a !important;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Khmer OS Siemreap', 'Siemreap', sans-serif !important;
        }
        body * { visibility: hidden; }
        .main-area, .main-content { margin: 0 !important; padding: 0 !important; background: #ffffff !important; }
        .sidebar, .top-header, .stat-card form, button, a.btn-outline { display: none !important; }
        .stat-card { border: 1px solid #cbd5e1 !important; background: #ffffff !important; color: #0f172a !important; break-inside: avoid; }
        .content-area, .content-area * { visibility: visible; color: #0f172a !important; }
        .content-area { position: absolute; left: 0; top: 0; width: 100%; }
    }
</style>
@endsection

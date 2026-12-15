@extends('layouts.admin')

@section('title', 'ព័ត៌មានឯកសារ')
@section('page-title', 'ឯកសារ')
@section('breadcrumb', 'EADMS / ឯកសារ / ព័ត៌មានលម្អិត')

@section('content')
@php
    $currentUser   = Auth::user();
    $userRole      = $currentUser?->role?->role_name;

    $canApprove    = $currentUser?->can('approve', $document) ?? false;
    $canReject     = $currentUser?->can('reject', $document) ?? false;
    $canReturn     = $currentUser?->can('returnForRevision', $document) ?? false;
    $canArchive    = $currentUser?->can('archive', $document) ?? false;
    $canEdit       = $currentUser?->can('update', $document) ?? false;
    $canDelete     = $currentUser?->can('delete', $document) ?? false;
    $canForward    = ($currentUser?->can('view', $document) ?? false) && $document->status !== 'archived';

    $statusConfig = [
        'draft'          => ['label' => 'សេចក្ដីព្រាង',   'bg' => '#F1F5F9', 'color' => '#475569'],
        'pending_review' => ['label' => 'រង់ចាំពិនិត្យ', 'bg' => '#FEF3C7', 'color' => '#D97706'],
        'approved'       => ['label' => 'អនុម័ត',          'bg' => '#D1FAE5', 'color' => '#059669'],
        'rejected'       => ['label' => 'បដិសេធ',          'bg' => '#FEE2E2', 'color' => '#DC2626'],
        'archived'       => ['label' => 'បណ្ណាសារ',        'bg' => '#EDE9FE', 'color' => '#7C3AED'],
    ];
    $sc = $statusConfig[$document->status] ?? ['label' => $document->status, 'bg' => '#F1F5F9', 'color' => '#64748B'];

    $secMap = [
        'public'       => ['label' => 'សាធារណៈ', 'color' => '#2563EB', 'bg' => '#EFF6FF'],
        'normal'       => ['label' => 'ធម្មតា',   'color' => '#059669', 'bg' => '#D1FAE5'],
        'confidential' => ['label' => 'ឯកជន',    'color' => '#D97706', 'bg' => '#FEF3C7'],
        'secret'       => ['label' => 'សម្ងាត់',  'color' => '#DC2626', 'bg' => '#FEE2E2'],
    ];
    $sm = $secMap[$document->security_level] ?? ['label' => $document->security_level, 'color' => '#64748B', 'bg' => '#F1F5F9'];
@endphp

<div x-data="workflowPanel()" style="display:flex; flex-direction:column; gap:1.75rem;">

    {{-- ──────────────────────────────────────────────────────── --}}
    {{-- HEADER                                                   --}}
    {{-- ──────────────────────────────────────────────────────── --}}
    <x-page-header :backUrl="route('documents.index')">
        <x-slot:title>
            <div class="flex items-center gap-3 flex-wrap">
                <span>{{ $document->title }}</span>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold font-khmer align-middle" style="background:{{ $sc['bg'] }}; color:{{ $sc['color'] }};">
                    {{ $sc['label'] }}
                </span>
            </div>
        </x-slot:title>

        <x-slot:subtitle>
            <div class="flex items-center gap-2 flex-wrap">
                <span class="font-mono font-bold text-slate-700 dark:text-slate-300">{{ $document->document_no }}</span>
                @if($document->category)
                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold font-khmer" style="background:{{ $document->category->color }}18; color:{{ $document->category->color }}; border:1px solid {{ $document->category->color }}40;">
                        {{ $document->category->category_name }}
                    </span>
                @endif
                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold font-khmer" style="background:{{ $sm['bg'] }}; color:{{ $sm['color'] }};">
                    {{ $sm['label'] }}
                </span>
            </div>
        </x-slot:subtitle>

        <x-slot:actions>
            @if($canEdit)
            <a href="{{ route('documents.edit', $document->document_id) }}" class="btn-outline font-khmer inline-flex items-center gap-1.5 py-2 px-3 text-sm">
                <i data-lucide="edit" class="w-4 h-4"></i>
                {{ __('កែប្រែ') }}
            </a>
            @endif
            @if($canDelete)
            <form action="{{ route('documents.destroy', $document->document_id) }}" method="POST"
                  onsubmit="return confirm('តើអ្នកពិតជាចង់លុបឯកសារនេះមែនទេ?');"
                  class="inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn-outline text-red-600 hover:text-red-700 border-red-200 hover:border-red-300 font-khmer inline-flex items-center gap-1.5 py-2 px-3 text-sm">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    {{ __('លុប') }}
                </button>
            </form>
            @endif
        </x-slot:actions>
    </x-page-header>

    {{-- ──────────────────────────────────────────────────────── --}}
    {{-- ACTION / APPROVAL PANEL (ផ្ទាំងចាត់ចែង)               --}}
    {{-- ──────────────────────────────────────────────────────── --}}
    <div class="stat-card" style="padding:1.25rem 1.5rem;">
        <p class="font-khmer-title" style="font-size:0.9375rem; color:#475569; font-weight:700; margin:0 0 1rem; letter-spacing:0.05em;">ផ្ទាំងចាត់ចែង និងអនុម័ត (Action Panel)</p>
        <div style="display:flex; flex-wrap:wrap; gap:0.75rem;">

            {{-- Forward --}}
            @if($canForward)
            <button @click="openModal('forward')"
                    style="display:inline-flex; align-items:center; gap:0.5rem; padding:0.6875rem 1.25rem; background:#3B82F6; color:#fff; border:none; border-radius:0.625rem; font-weight:600; cursor:pointer; font-family:'Siemreap',sans-serif; font-size:0.9375rem; transition:background 0.15s;"
                    onmouseover="this.style.background='#2563EB'" onmouseout="this.style.background='#3B82F6'">
                <i data-lucide="external-link" class="w-4 h-4"></i>
                បញ្ជូនបន្ត / ចាត់ការ
            </button>
            @endif

            {{-- Approve: policy gated (admin + director) --}}
            @if($canApprove)
            <button @click="openModal('approve')"
                    style="display:inline-flex; align-items:center; gap:0.5rem; padding:0.6875rem 1.25rem; background:#10B981; color:#fff; border:none; border-radius:0.625rem; font-weight:600; cursor:pointer; font-family:'Siemreap',sans-serif; font-size:0.9375rem; transition:background 0.15s;"
                    onmouseover="this.style.background='#059669'" onmouseout="this.style.background='#10B981'">
                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                ឯកភាព / អនុម័ត
            </button>
            @endif

            {{-- Comment --}}
            <button @click="openModal('comment')"
                    style="display:inline-flex; align-items:center; gap:0.5rem; padding:0.6875rem 1.25rem; background:#F59E0B; color:#fff; border:none; border-radius:0.625rem; font-weight:600; cursor:pointer; font-family:'Siemreap',sans-serif; font-size:0.9375rem; transition:background 0.15s;"
                    onmouseover="this.style.background='#D97706'" onmouseout="this.style.background='#F59E0B'">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                ដាក់ចំណារ / មតិ
            </button>

            {{-- Reject --}}
            @if($canReject && !in_array($document->status, ['approved','archived','rejected']))
            <button @click="openModal('reject')"
                    style="display:inline-flex; align-items:center; gap:0.5rem; padding:0.6875rem 1.25rem; background:#EF4444; color:#fff; border:none; border-radius:0.625rem; font-weight:600; cursor:pointer; font-family:'Siemreap',sans-serif; font-size:0.9375rem; transition:background 0.15s;"
                    onmouseover="this.style.background='#DC2626'" onmouseout="this.style.background='#EF4444'">
                <i data-lucide="x-circle" class="w-4 h-4"></i>
                បដិសេធ / កែសម្រួល
            </button>
            @endif

            {{-- Return --}}
            @if($canReturn)
            <button @click="openModal('return')"
                    style="display:inline-flex; align-items:center; gap:0.5rem; padding:0.6875rem 1.25rem; background:#F97316; color:#fff; border:none; border-radius:0.625rem; font-weight:600; cursor:pointer; font-family:'Siemreap',sans-serif; font-size:0.9375rem; transition:background 0.15s;"
                    onmouseover="this.style.background='#EA580C'" onmouseout="this.style.background='#F97316'">
                <i data-lucide="corner-up-left" class="w-4 h-4"></i>
                ត្រឡប់ / ចាក់ចុះ
            </button>
            @endif

            {{-- Archive --}}
            @if($canArchive && $document->status === 'approved')
            <button @click="openModal('archive')"
                    style="display:inline-flex; align-items:center; gap:0.5rem; padding:0.6875rem 1.25rem; background:#8B5CF6; color:#fff; border:none; border-radius:0.625rem; font-weight:600; cursor:pointer; font-family:'Siemreap',sans-serif; font-size:0.9375rem; transition:background 0.15s;"
                    onmouseover="this.style.background='#7C3AED'" onmouseout="this.style.background='#8B5CF6'">
                <i data-lucide="archive" class="w-4 h-4"></i>
                ដាក់បណ្ណាសារ
            </button>
            @endif

        </div>
    </div>

    {{-- ──────────────────────────────────────────────────────── --}}
    {{-- MAIN CONTENT (2-column on desktop, stacked on tablet/phone) --}}
    {{-- ──────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- LEFT COLUMN --}}
        <div class="lg:col-span-8 flex flex-col gap-6 min-w-0">

            {{-- Core Document Info --}}
            <div class="stat-card p-5 sm:p-7 min-w-0">
                <div style="display:flex; align-items:center; gap:0.625rem; margin-bottom:1.5rem;">
                    <div style="width:0.3125rem; height:1.5rem; background:#C9A227; border-radius:9999px;"></div>
                    <h2 class="font-khmer-title font-bold text-slate-900 dark:text-slate-100" style="font-size:1.125rem; margin:0;">ព័ត៌មានអត្តសញ្ញាណឯកសារ</h2>
                </div>
                <dl class="grid grid-cols-1 sm:grid-cols-[10rem_1fr] gap-y-2 sm:gap-y-3.5 gap-x-4 items-baseline">
                    <dt style="font-size:0.875rem; font-weight:700; color:#475569; font-family:'Siemreap',sans-serif;">លេខឯកសារ</dt>
                    <dd class="break-words min-w-0" style="font-size:1.0625rem; font-weight:800; color:#0F172A; margin:0; font-family:'Inter',sans-serif;">{{ $document->document_no }}</dd>

                    <dt style="font-size:0.875rem; font-weight:700; color:#475569; font-family:'Siemreap',sans-serif;">ការិយាល័យ</dt>
                    <dd class="break-words min-w-0" style="font-size:0.9375rem; color:#0F172A; font-weight:600; margin:0; font-family:'Siemreap',sans-serif;">{{ $document->department?->department_name ?? '—' }}</dd>

                    <dt style="font-size:0.875rem; font-weight:700; color:#475569; font-family:'Siemreap',sans-serif;">ចុះបញ្ជីដោយ</dt>
                    <dd class="break-words min-w-0" style="font-size:0.9375rem; color:#0F172A; font-weight:600; margin:0; font-family:'Siemreap',sans-serif;">{{ $document->creator?->name ?? '—' }}</dd>

                    @if($document->issue_date)
                    <dt style="font-size:0.875rem; font-weight:700; color:#475569; font-family:'Siemreap',sans-serif;">កាលបរិច្ឆេទចេញ</dt>
                    <dd style="font-size:0.9375rem; font-weight:700; color:#0F172A; margin:0; font-family:'Inter',sans-serif;">{{ $document->issue_date->format('d / m / Y') }}</dd>
                    @endif

                    @if($document->receive_date)
                    <dt style="font-size:0.875rem; font-weight:700; color:#475569; font-family:'Siemreap',sans-serif;">កាលបរិច្ឆេទទទួល</dt>
                    <dd style="font-size:0.9375rem; font-weight:700; color:#0F172A; margin:0; font-family:'Inter',sans-serif;">{{ $document->receive_date->format('d / m / Y') }}</dd>
                    @endif

                    @if($document->description)
                    <dt style="font-size:0.875rem; font-weight:700; color:#475569; font-family:'Siemreap',sans-serif; align-self:flex-start; padding-top:0.125rem;">បរិយាយ</dt>
                    <dd class="break-words min-w-0" style="font-size:0.9375rem; color:#1E293B; margin:0; font-family:'Siemreap',sans-serif; line-height:1.75;">{{ $document->description }}</dd>
                    @endif
                </dl>
            </div>

            {{-- Attached Files --}}
            @if($document->files->count() > 0)
            <div class="stat-card p-5 sm:p-7 min-w-0">
                <div style="display:flex; align-items:center; gap:0.625rem; margin-bottom:1.25rem;">
                    <div style="width:0.3125rem; height:1.5rem; background:#3B82F6; border-radius:9999px;"></div>
                    <h2 class="font-khmer-title font-bold text-slate-900 dark:text-slate-100" style="font-size:1.125rem; margin:0;">ឯកសារភ្ជាប់ ({{ $document->files->count() }})</h2>
                </div>
                <div style="display:flex; flex-direction:column; gap:0.625rem;">
                    @foreach($document->files as $file)
                    @php
                        $ext = strtolower($file->file_extension ?? pathinfo($file->file_name, PATHINFO_EXTENSION));
                        $isImage = in_array($ext, ['png','jpg','jpeg']);
                        $isPdf   = $ext === 'pdf';
                        $iconBg  = $isPdf ? '#FEE2E2' : ($isImage ? '#EDE9FE' : '#DBEAFE');
                        $iconClr = $isPdf ? '#DC2626' : ($isImage ? '#7C3AED' : '#2563EB');
                    @endphp
                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 p-3.5 bg-slate-50 border border-slate-200 rounded-xl">
                        <div style="width:2.5rem; height:2.5rem; border-radius:0.5rem; display:flex; align-items:center; justify-content:center; background:{{ $iconBg }}; flex-shrink:0;">
                            <i data-lucide="file" class="w-5 h-5" style="color: {{ $iconClr }};"></i>
                        </div>
                        <div style="flex:1; min-width:0;">
                            <p style="margin:0; font-size:0.9375rem; font-weight:700; color:#0F172A; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $file->original_name ?? $file->file_name }}</p>
                            <p style="margin:0; font-size:0.8rem; color:#475569; font-weight:500; font-family:'Inter',sans-serif;">{{ $file->human_file_size }} &bull; {{ strtoupper($ext) }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto sm:shrink-0">
                            @if($isPdf || $isImage)
                            <a href="{{ $file->preview_url }}" target="_blank"
                               class="min-h-[40px] flex-1 sm:flex-initial justify-center"
                               style="display:flex; align-items:center; gap:0.375rem; font-size:0.875rem; font-weight:600; color:#0D9488; text-decoration:none; padding:0.5rem 0.875rem; border:1px solid #99F6E4; border-radius:0.5rem; background:#F0FDFA; white-space:nowrap;">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                                {{ __('មើល') }}
                            </a>
                            @endif
                            <a href="{{ $file->download_url }}" target="_blank" download
                               class="min-h-[40px] flex-1 sm:flex-initial justify-center"
                               style="display:flex; align-items:center; gap:0.375rem; font-size:0.875rem; font-weight:600; color:#2563EB; text-decoration:none; padding:0.5rem 0.875rem; border:1px solid #BFDBFE; border-radius:0.5rem; background:#EFF6FF; white-space:nowrap;">
                                <i data-lucide="download" class="w-4 h-4"></i>
                                {{ __('Download') }}
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- ─────────────────────────────────────────────── --}}
            {{-- HISTORY TIMELINE (ប្រវត្តិលំហូរឯកសារ)         --}}
            {{-- ─────────────────────────────────────────────── --}}
            <div class="stat-card p-5 sm:p-7 min-w-0">
                <div style="display:flex; align-items:center; gap:0.625rem; margin-bottom:1.75rem;">
                    <div style="width:0.3125rem; height:1.5rem; background:#8B5CF6; border-radius:9999px;"></div>
                    <h2 class="font-khmer-title font-bold text-slate-900 dark:text-slate-100" style="font-size:1.125rem; margin:0;">ប្រវត្តិលំហូរឯកសារ</h2>
                </div>

                @php
                    // Merge routings + statusHistory into one chronological timeline
                    $timelineItems = collect();

                    // Opening: document creation from status history (old_status = null)
                    foreach ($document->routings as $r) {
                        $timelineItems->push([
                            'type'         => 'routing',
                            'created_at'   => $r->created_at,
                            'action'       => $r->action,
                            'action_label' => $r->action_label,
                            'color'        => $r->action_color,
                            'actor'        => $r->sender?->name ?? '—',
                            'actor_role'   => $r->sender?->role?->description ?? '',
                            'receiver'     => $r->receiverUser?->name ?? $r->receiverDept?->department_name ?? null,
                            'remarks'      => $r->remarks,
                        ]);
                    }

                    // If no routings yet, build from status history
                    if ($timelineItems->isEmpty()) {
                        foreach ($document->statusHistory as $sh) {
                            $timelineItems->push([
                                'type'         => 'status',
                                'created_at'   => $sh->created_at,
                                'action'       => $sh->new_status,
                                'action_label' => $sh->old_status === null ? 'ចុះបញ្ជី' : 'ផ្លាស់ប្ដូរស្ថានភាព',
                                'color'        => '#64748B',
                                'actor'        => $sh->changedBy?->name ?? '—',
                                'actor_role'   => $sh->changedBy?->role?->description ?? '',
                                'receiver'     => null,
                                'remarks'      => $sh->remark,
                            ]);
                        }
                    }

                    // Always add the creation entry at the top if no routing for 'created'
                    if ($timelineItems->where('action','created')->isEmpty()) {
                        $timelineItems->prepend([
                            'type'         => 'created',
                            'created_at'   => $document->created_at,
                            'action'       => 'created',
                            'action_label' => 'ចុះបញ្ជី',
                            'color'        => '#64748B',
                            'actor'        => $document->creator?->name ?? '—',
                            'actor_role'   => $document->creator?->role?->description ?? '',
                            'receiver'     => null,
                            'remarks'      => null,
                        ]);
                    }

                    $timeline = $timelineItems->sortBy('created_at')->values();
                @endphp

                @if($timeline->isEmpty())
                    <p style="color:#64748B; font-weight:500; font-family:'Siemreap',sans-serif; text-align:center; padding:2rem 0;">មិនទាន់មានប្រវត្តិចលនាឯកសារ</p>
                @else
                <div style="position:relative; padding-left:2rem;">
                    {{-- Vertical line --}}
                    <div style="position:absolute; left:0.6875rem; top:0.75rem; bottom:0.75rem; width:2px; background:linear-gradient(to bottom, #E2E8F0, #CBD5E1); border-radius:9999px;"></div>

                    @foreach($timeline as $index => $item)
                    @php
                        $isLast = $index === $timeline->count() - 1;
                    @endphp
                    <div style="position:relative; margin-bottom:{{ $isLast ? '0' : '2rem' }};">
                        {{-- Dot --}}
                        <div style="position:absolute; left:-1.4375rem; top:0.25rem; width:1.0625rem; height:1.0625rem; border-radius:50%; background:{{ $item['color'] }}; border:2.5px solid #fff; box-shadow:0 0 0 3px {{ $item['color'] }}30;"></div>

                        {{-- Content --}}
                        <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:0.875rem; padding:1rem 1.25rem; margin-left:0.25rem;">
                            {{-- Action badge + Time --}}
                            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.625rem;">
                                <span style="display:inline-block; padding:0.25rem 0.75rem; border-radius:9999px; font-size:0.8125rem; font-weight:700; background:{{ $item['color'] }}18; color:{{ $item['color'] }}; font-family:'Siemreap',sans-serif; border:1px solid {{ $item['color'] }}30;">
                                    {{ $item['action_label'] }}
                                </span>
                                <time style="font-size:0.8rem; color:#475569; font-family:'Inter',sans-serif; font-weight:600;">
                                    {{ \Carbon\Carbon::parse($item['created_at'])->format('d/m/Y • H:i') }}
                                </time>
                            </div>

                            {{-- Actor --}}
                            <div style="display:flex; align-items:center; gap:0.625rem; margin-bottom:{{ ($item['receiver'] || $item['remarks']) ? '0.625rem' : '0' }};">
                                <div style="width:2rem; height:2rem; border-radius:50%; background:#0D2137; color:#F0C94A; display:flex; align-items:center; justify-content:center; font-weight:700; font-family:'Inter',sans-serif; font-size:0.75rem; flex-shrink:0;">
                                    {{ strtoupper(substr($item['actor'], 0, 2)) }}
                                </div>
                                <div>
                                    <p style="margin:0; font-size:0.9375rem; font-weight:700; color:#0F172A; font-family:'Siemreap',sans-serif;">{{ $item['actor'] }}</p>
                                    @if($item['actor_role'])
                                        <p style="margin:0; font-size:0.8rem; color:#475569; font-weight:500; font-family:'Siemreap',sans-serif;">{{ $item['actor_role'] }}</p>
                                    @endif
                                </div>
                            </div>

                            {{-- Receiver --}}
                            @if($item['receiver'])
                            <div style="display:flex; align-items:center; gap:0.375rem; margin-bottom:{{ $item['remarks'] ? '0.625rem' : '0' }}; padding:0.5rem 0.75rem; background:#EFF6FF; border-radius:0.5rem; border:1px solid #BFDBFE;">
                                <i data-lucide="external-link" class="w-4 h-4" style="color: #3B82F6;"></i>
                                <span style="font-size:0.875rem; font-weight:600; color:#1D4ED8; font-family:'Siemreap',sans-serif;">បញ្ជូនទៅ: {{ $item['receiver'] }}</span>
                            </div>
                            @endif

                            {{-- Remarks --}}
                            @if($item['remarks'])
                            <div style="padding:0.75rem 1rem; background:#FFFBEB; border-left:3px solid #F59E0B; border-radius:0 0.5rem 0.5rem 0; margin-top:0.375rem;">
                                <p style="margin:0; font-size:0.8125rem; font-weight:600; color:#92400E; font-family:'Siemreap',sans-serif; margin-bottom:0.25rem;">ចំណារ / មតិ</p>
                                <p style="margin:0; font-size:0.9rem; color:#78350F; font-family:'Siemreap',sans-serif; line-height:1.7;">{{ $item['remarks'] }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        {{-- RIGHT COLUMN --}}
        <div class="lg:col-span-4 flex flex-col gap-5 lg:sticky lg:top-20 min-w-0">

            {{-- Status --}}
            <div class="stat-card" style="padding:1.5rem;">
                <p style="font-size:0.8125rem; font-weight:700; color:#475569; margin:0 0 0.625rem; font-family:'Siemreap',sans-serif; text-transform:uppercase; letter-spacing:0.05em;">ស្ថានភាព</p>
                <span style="display:inline-block; padding:0.5rem 1.25rem; border-radius:9999px; font-size:1rem; font-weight:700; background:{{ $sc['bg'] }}; color:{{ $sc['color'] }}; font-family:'Siemreap',sans-serif;">
                    {{ $sc['label'] }}
                </span>
            </div>

            {{-- Security --}}
            <div class="stat-card" style="padding:1.5rem;">
                <p style="font-size:0.8125rem; font-weight:700; color:#475569; margin:0 0 0.625rem; font-family:'Siemreap',sans-serif; text-transform:uppercase; letter-spacing:0.05em;">កម្រិតសម្ងាត់</p>
                <span style="display:inline-block; padding:0.5rem 1.25rem; border-radius:9999px; font-size:1rem; font-weight:700; background:{{ $sm['bg'] }}; color:{{ $sm['color'] }}; font-family:'Siemreap',sans-serif;">
                    {{ $sm['label'] }}
                </span>
            </div>

            {{-- Meta --}}
            <div class="stat-card" style="padding:1.5rem;">
                <p style="font-size:0.8125rem; font-weight:700; color:#475569; margin:0 0 1rem; font-family:'Siemreap',sans-serif; text-transform:uppercase; letter-spacing:0.05em;">ព័ត៌មានបន្ថែម</p>
                <div style="display:flex; flex-direction:column; gap:0.875rem;">
                    <div>
                        <p style="font-size:0.8rem; color:#475569; font-weight:600; margin:0 0 0.125rem; font-family:'Siemreap',sans-serif;">ចំនួនឯកសារភ្ជាប់</p>
                        <p style="font-size:1rem; font-weight:800; color:#0F172A; margin:0; font-family:'Inter',sans-serif;">{{ $document->files_count }}</p>
                    </div>
                    <div>
                        <p style="font-size:0.8rem; color:#475569; font-weight:600; margin:0 0 0.125rem; font-family:'Siemreap',sans-serif;">ចុះបញ្ជីនៅ</p>
                        <p style="font-size:0.875rem; font-weight:700; color:#0F172A; margin:0; font-family:'Inter',sans-serif;">{{ $document->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p style="font-size:0.8rem; color:#475569; font-weight:600; margin:0 0 0.125rem; font-family:'Siemreap',sans-serif;">ចំនួនការចាត់ការ</p>
                        <p style="font-size:1rem; font-weight:800; color:#0F172A; margin:0; font-family:'Inter',sans-serif;">{{ $document->routings->count() }}</p>
                    </div>
                </div>
            </div>

            {{-- Danger Zone --}}
            <div class="stat-card" style="padding:1.25rem; border:1px solid #FEE2E2; background:#FFF5F5;">
                <p style="font-size:0.8125rem; font-weight:700; color:#DC2626; margin:0 0 0.75rem; font-family:'Siemreap',sans-serif;">ស្ថានភាពគ្រោះថ្នាក់</p>
                <form action="{{ route('documents.destroy', $document->document_id) }}" method="POST"
                      onsubmit="return confirm('លុបឯកសារ «{{ $document->document_no }}» ? សកម្មភាពនេះមិនអាចដកហូតវិញ!')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            style="display:inline-flex; align-items:center; gap:0.5rem; padding:0.625rem 1.125rem; background:#EF4444; color:#fff; border:none; border-radius:0.625rem; font-weight:600; cursor:pointer; font-family:'Siemreap',sans-serif; font-size:0.875rem; width:100%; justify-content:center;">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                        លុបឯកសារ
                    </button>
                </form>
            </div>

        </div>
    </div>

    {{-- ──────────────────────────────────────────────────────── --}}
    {{-- ACTION MODALS                                            --}}
    {{-- ──────────────────────────────────────────────────────── --}}
    <div x-show="modalOpen" x-cloak
         class="p-3 sm:p-4"
         style="position:fixed; inset:0; z-index:60; display:flex; align-items:center; justify-content:center; background:rgba(0,0,0,0.55); backdrop-filter:blur(4px);"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        <div class="max-h-[90vh] overflow-y-auto"
             style="background:#fff; border-radius:1rem; box-shadow:0 25px 60px rgba(0,0,0,0.3); width:100%; max-width:38rem; overflow-x:hidden;"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">

            {{-- Modal Header --}}
            <div style="padding:1.25rem 1.5rem; background:#f8fafc; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; justify-content:space-between;">
                <h3 class="font-khmer-title" style="color:#0F172A; font-size:1.125rem; font-weight:700; margin:0;" x-text="modalTitle"></h3>
                <button @click="closeModal()" style="color:#64748B; background:none; border:none; cursor:pointer;">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            {{-- ── FORWARD Modal --}}
            <template x-if="activeModal === 'forward'">
                <form action="{{ route('documents.forward', $document->document_id) }}" method="POST">
                    @csrf
                    <div style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem; font-family:'Siemreap',sans-serif;">
                        <div>
                            <label style="display:block; font-size:0.9375rem; font-weight:700; color:#0F172A; margin-bottom:0.5rem;">ការិយាល័យ / ដេប៉ាតឺម៉ង់ទទួល</label>
                            <select name="receiver_dept_id" class="eadms-input" style="width:100%;">
                                <option value="">-- ជ្រើសរើសការិយាល័យ --</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->department_id }}">{{ $dept->department_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display:block; font-size:0.9375rem; font-weight:700; color:#0F172A; margin-bottom:0.5rem;">ឬ ជ្រើសរើសអ្នកទទួល</label>
                            <select name="receiver_user_id" class="eadms-input" style="width:100%;">
                                <option value="">-- ជ្រើសរើសអ្នកទទួល --</option>
                                @foreach($users as $u)
                                    <option value="{{ $u->user_id }}">{{ $u->name }} ({{ $u->role?->description ?? $u->username }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display:block; font-size:0.9375rem; font-weight:700; color:#0F172A; margin-bottom:0.5rem;">ចំណារ / បញ្ជាក់ (Optional)</label>
                            <textarea name="remarks" rows="3" class="eadms-input" style="width:100%; resize:vertical;" placeholder="បញ្ចូលចំណារ ឬ ការណែនាំ..."></textarea>
                        </div>
                    </div>
                    <div style="padding:1rem 1.5rem; background:#F8FAFC; border-top:1px solid #F1F5F9; display:flex; justify-content:flex-end; gap:0.75rem;">
                        <button type="button" @click="closeModal()" class="btn-outline" style="font-family:'Siemreap',sans-serif;">បោះបង់</button>
                        <button type="submit" style="padding:0.6875rem 1.5rem; background:#3B82F6; color:#fff; border:none; border-radius:0.625rem; font-weight:600; cursor:pointer; font-family:'Siemreap',sans-serif; font-size:0.9375rem;">
                            បញ្ជូនបន្ត
                        </button>
                    </div>
                </form>
            </template>

            {{-- ── APPROVE Modal --}}
            <template x-if="activeModal === 'approve'">
                <form action="{{ route('documents.approve', $document->document_id) }}" method="POST">
                    @csrf
                    <div style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem; font-family:'Siemreap',sans-serif;">
                        <div style="padding:1rem; background:#D1FAE5; border-radius:0.75rem; border:1px solid #A7F3D0; display:flex; gap:0.75rem;">
                            <i data-lucide="check-circle-2" class="w-5 h-5" style="color: #059669; flex-shrink:0; margin-top:0.125rem;"></i>
                            <p style="margin:0; font-size:0.9375rem; color:#065F46;">លោកអ្នកកំពុងដាក់ <strong>ឯកភាព/អនុម័ត</strong> ឯកសារ «{{ $document->document_no }}»</p>
                        </div>
                        <div>
                            <label style="display:block; font-size:0.9375rem; font-weight:700; color:#0F172A; margin-bottom:0.5rem;">ចំណារ / ហត្ថលេខាផ្លូវការ (Optional)</label>
                            <textarea name="remarks" rows="3" class="eadms-input" style="width:100%; resize:vertical;" placeholder="បញ្ចូលចំណារអនុម័ត ឬ ប្រកាសផ្លូវការ..."></textarea>
                        </div>
                    </div>
                    <div style="padding:1rem 1.5rem; background:#F8FAFC; border-top:1px solid #F1F5F9; display:flex; justify-content:flex-end; gap:0.75rem;">
                        <button type="button" @click="closeModal()" class="btn-outline" style="font-family:'Siemreap',sans-serif;">បោះបង់</button>
                        <button type="submit" style="padding:0.6875rem 1.5rem; background:#10B981; color:#fff; border:none; border-radius:0.625rem; font-weight:600; cursor:pointer; font-family:'Siemreap',sans-serif; font-size:0.9375rem;">
                            ✓ ឯកភាព / អនុម័ត
                        </button>
                    </div>
                </form>
            </template>

            {{-- ── COMMENT Modal --}}
            <template x-if="activeModal === 'comment'">
                <form action="{{ route('documents.comment', $document->document_id) }}" method="POST">
                    @csrf
                    <div style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem; font-family:'Siemreap',sans-serif;">
                        <div>
                            <label style="display:block; font-size:0.9375rem; font-weight:700; color:#0F172A; margin-bottom:0.5rem;">ចំណារ / មតិ <span style="color:#EF4444;">*</span></label>
                            <textarea name="remarks" rows="4" required class="eadms-input" style="width:100%; resize:vertical;" placeholder="បញ្ចូលចំណារ ឬ មតិយោបល់ផ្លូវការ..."></textarea>
                        </div>
                    </div>
                    <div style="padding:1rem 1.5rem; background:#F8FAFC; border-top:1px solid #F1F5F9; display:flex; justify-content:flex-end; gap:0.75rem;">
                        <button type="button" @click="closeModal()" class="btn-outline" style="font-family:'Siemreap',sans-serif;">បោះបង់</button>
                        <button type="submit" style="padding:0.6875rem 1.5rem; background:#F59E0B; color:#fff; border:none; border-radius:0.625rem; font-weight:600; cursor:pointer; font-family:'Siemreap',sans-serif; font-size:0.9375rem;">
                            បន្ថែមចំណារ
                        </button>
                    </div>
                </form>
            </template>

            {{-- ── REJECT Modal --}}
            <template x-if="activeModal === 'reject'">
                <form action="{{ route('documents.reject', $document->document_id) }}" method="POST">
                    @csrf
                    <div style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem; font-family:'Siemreap',sans-serif;">
                        <div style="padding:1rem; background:#FEE2E2; border-radius:0.75rem; border:1px solid #FECACA; display:flex; gap:0.75rem;">
                            <i data-lucide="alert-triangle" class="w-5 h-5" style="color: #DC2626; flex-shrink:0; margin-top:0.125rem;"></i>
                            <p style="margin:0; font-size:0.9375rem; color:#991B1B;">ចំណារ <strong>ចាំបាច់ត្រូវ</strong>ផ្ដល់ ដើម្បីពន្យល់ហេតុផលនៃការបដិសេធ</p>
                        </div>
                        <div>
                            <label style="display:block; font-size:0.9375rem; font-weight:700; color:#0F172A; margin-bottom:0.5rem;">ហេតុផលបដិសេធ <span style="color:#EF4444;">*</span></label>
                            <textarea name="remarks" rows="4" required minlength="5" class="eadms-input" style="width:100%; resize:vertical;" placeholder="បញ្ចូលហេតុផល ឬ ការណែនាំដើម្បីកែសម្រួល..."></textarea>
                        </div>
                    </div>
                    <div style="padding:1rem 1.5rem; background:#F8FAFC; border-top:1px solid #F1F5F9; display:flex; justify-content:flex-end; gap:0.75rem;">
                        <button type="button" @click="closeModal()" class="btn-outline" style="font-family:'Siemreap',sans-serif;">បោះបង់</button>
                        <button type="submit" style="padding:0.6875rem 1.5rem; background:#EF4444; color:#fff; border:none; border-radius:0.625rem; font-weight:600; cursor:pointer; font-family:'Siemreap',sans-serif; font-size:0.9375rem;">
                            បដិសេធ
                        </button>
                    </div>
                </form>
            </template>

            {{-- ── RETURN Modal --}}
            <template x-if="activeModal === 'return'">
                <form action="{{ route('documents.return', $document->document_id) }}" method="POST">
                    @csrf
                    <div style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem; font-family:'Siemreap',sans-serif;">
                        <div>
                            <label style="display:block; font-size:0.9375rem; font-weight:700; color:#0F172A; margin-bottom:0.5rem;">ចំណារត្រឡប់ / ការណែនាំ <span style="color:#EF4444;">*</span></label>
                            <textarea name="remarks" rows="4" required minlength="5" class="eadms-input" style="width:100%; resize:vertical;" placeholder="ផ្ដល់ការណែនាំ ឬ ចំណាំ ដើម្បីឱ្យអ្នកបញ្ចូលឯកសារកែ..."></textarea>
                        </div>
                    </div>
                    <div style="padding:1rem 1.5rem; background:#F8FAFC; border-top:1px solid #F1F5F9; display:flex; justify-content:flex-end; gap:0.75rem;">
                        <button type="button" @click="closeModal()" class="btn-outline" style="font-family:'Siemreap',sans-serif;">បោះបង់</button>
                        <button type="submit" style="padding:0.6875rem 1.5rem; background:#F97316; color:#fff; border:none; border-radius:0.625rem; font-weight:600; cursor:pointer; font-family:'Siemreap',sans-serif; font-size:0.9375rem;">
                            ត្រឡប់ដើម្បីកែ
                        </button>
                    </div>
                </form>
            </template>

            {{-- ── ARCHIVE Modal --}}
            <template x-if="activeModal === 'archive'">
                <form action="{{ route('documents.archive', $document->document_id) }}" method="POST">
                    @csrf
                    <div style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem; font-family:'Siemreap',sans-serif;">
                        <div style="padding:1rem; background:#EDE9FE; border-radius:0.75rem; border:1px solid #DDD6FE;">
                            <p style="margin:0; font-size:0.9375rem; color:#5B21B6;">ឯកសារនេះនឹងត្រូវបានដាក់ក្នុង <strong>បណ្ណាសារ</strong> ។ វានឹងអាចមើលបានប៉ុន្តែមិនអាចកែប្រែទៀតទេ។</p>
                        </div>
                        <div>
                            <label style="display:block; font-size:0.9375rem; font-weight:700; color:#0F172A; margin-bottom:0.5rem;">ចំណារ (Optional)</label>
                            <textarea name="remarks" rows="2" class="eadms-input" style="width:100%; resize:vertical;" placeholder="ចំណាំបន្ថែម..."></textarea>
                        </div>
                    </div>
                    <div style="padding:1rem 1.5rem; background:#F8FAFC; border-top:1px solid #F1F5F9; display:flex; justify-content:flex-end; gap:0.75rem;">
                        <button type="button" @click="closeModal()" class="btn-outline" style="font-family:'Siemreap',sans-serif;">បោះបង់</button>
                        <button type="submit" style="padding:0.6875rem 1.5rem; background:#8B5CF6; color:#fff; border:none; border-radius:0.625rem; font-weight:600; cursor:pointer; font-family:'Siemreap',sans-serif; font-size:0.9375rem;">
                            ដាក់បណ្ណាសារ
                        </button>
                    </div>
                </form>
            </template>

        </div>
    </div>

</div>

<script>
function workflowPanel() {
    const titles = {
        forward : 'បញ្ជូនបន្ត / ចាត់ការ (Forward Document)',
        approve : 'ឯកភាព / អនុម័ត (Approve)',
        comment : 'ដាក់ចំណារ / មតិ (Add Remark)',
        reject  : 'បដិសេធ / ត្រឡប់ (Reject)',
        'return': 'ត្រឡប់ដើម្បីកែ (Return for Revision)',
        archive : 'ដាក់បណ្ណាសារ (Archive)',
    };
    return {
        modalOpen  : false,
        activeModal: '',
        modalTitle : '',
        openModal(type) {
            this.activeModal = type;
            this.modalTitle  = titles[type] ?? type;
            this.modalOpen   = true;
        },
        closeModal() {
            this.modalOpen   = false;
            this.activeModal = '';
        }
    };
}
</script>
@endsection

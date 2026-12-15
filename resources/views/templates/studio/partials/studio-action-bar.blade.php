<div class="studio-no-print flex flex-wrap items-center justify-between gap-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 shadow-xs">
    <div class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-200 font-khmer">
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
        {{ __('មើលគំរូទំព័រ A4 ផ្ទាល់ (Live Preview)') }}
    </div>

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

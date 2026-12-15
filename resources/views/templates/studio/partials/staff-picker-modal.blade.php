<div x-show="pickerOpen"
     x-cloak
     class="studio-no-print fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-3 sm:p-4"
     x-on:keydown.escape.window="pickerOpen = false">
    <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden flex flex-col max-h-[85vh]"
         x-on:click.away="pickerOpen = false">
        <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
            <h3 class="font-khmer-title font-bold text-base text-slate-900 dark:text-slate-100 m-0">
                {{ __('ជ្រើសរើសមន្ត្រី និងគ្រូបច្ចេកទេស') }}
            </h3>
            <button type="button" x-on:click="pickerOpen = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="p-4 border-b border-slate-200 dark:border-slate-700 grid grid-cols-1 sm:grid-cols-12 gap-2.5 bg-slate-50 dark:bg-slate-800/70">
            <div class="sm:col-span-6">
                <input type="text"
                       x-model="pickerSearch"
                       placeholder="{{ __('ស្វែងរកឈ្មោះ ឬតួនាទី...') }}"
                       class="eadms-input w-full text-xs font-khmer">
            </div>
            <div class="sm:col-span-4">
                <select x-model="pickerDept" class="eadms-input w-full text-xs font-khmer">
                    <option value="">{{ __('គ្រប់ការិយាល័យ / ដេប៉ាតឺម៉ង់') }}</option>
                    @foreach($allDepartments as $dept)
                        <option value="{{ $dept->department_name }}">{{ $dept->department_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 flex">
                <button type="button"
                        x-on:click="toggleAllFiltered()"
                        class="btn-outline w-full text-xs py-1.5 px-2 font-khmer cursor-pointer">
                    {{ __('ទាំងអស់') }}
                </button>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-3 flex flex-col gap-1.5">
            <template x-for="u in filteredDirectory()" :key="u.user_id">
                <label class="flex items-center gap-3 p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50 cursor-pointer transition-colors">
                    <input type="checkbox"
                           :value="String(u.user_id)"
                           x-model="pickerSelectedIds"
                           class="w-4 h-4 accent-teal-600 rounded shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-bold text-slate-900 dark:text-slate-100 font-khmer truncate"
                             x-text="u.honorific + ' ' + u.name"></div>
                        <div class="text-xs text-slate-500 dark:text-slate-400 font-khmer truncate"
                             x-text="(u.position || '—') + (u.department ? ' • ' + u.department : '')"></div>
                    </div>
                </label>
            </template>
            <template x-if="filteredDirectory().length === 0">
                <p class="text-center py-8 text-xs text-slate-500 dark:text-slate-400 font-khmer">{{ __('រកមិនឃើញមន្ត្រីដែលត្រូវនឹងការស្វែងរកទេ។') }}</p>
            </template>
        </div>

        <div class="px-5 py-3.5 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between bg-slate-50 dark:bg-slate-800/70">
            <span class="text-xs text-slate-600 dark:text-slate-300 font-khmer"
                  x-text="'{{ __('បានជ្រើស៖ ') }}' + pickerSelectedIds.length"></span>
            <div class="flex items-center gap-2">
                <button type="button" x-on:click="pickerOpen = false" class="btn-outline text-xs py-2 px-4 font-khmer cursor-pointer">
                    {{ __('បោះបង់') }}
                </button>
                <button type="button" x-on:click="confirmPickerSelection()" class="btn-primary text-xs py-2 px-4 font-khmer cursor-pointer">
                    {{ __('បន្ថែមចូលលិខិត') }}
                </button>
            </div>
        </div>
    </div>
</div>

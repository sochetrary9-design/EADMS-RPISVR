@php
    $avatarPrompt = $avatarPrompt ?? __('ជ្រើសរើសរូបភាព (JPG, PNG)');
    $cvPrompt     = $cvPrompt ?? __('ជ្រើសរើសឯកសារ (PDF)');
    $showCvUpload = $showCvUpload ?? true;
@endphp

<div class="grid grid-cols-1 {{ $showCvUpload ? 'md:grid-cols-2' : '' }} gap-5" x-data="profileUploadFields()">
    {{-- ── Avatar Upload (JPG, PNG) ── --}}
    <div>
        <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('រូបថត (Avatar 4x6)') }}</label>
        <div x-on:click="if (!avatar.name) $refs.avatarInput.click()"
             :class="avatar.name ? 'cursor-default border-teal-400 dark:border-teal-500/70' : 'cursor-pointer border-slate-300 dark:border-slate-600 hover:bg-slate-100 dark:hover:bg-slate-700/60'"
             class="border-2 border-dashed p-5 rounded-xl text-center bg-slate-50 dark:bg-slate-800/50 relative overflow-hidden transition-colors min-h-[126px] flex flex-col justify-center">
            <input type="file"
                   x-ref="avatarInput"
                   name="avatar"
                   accept="image/jpeg,image/png,image/jpg"
                   x-on:change="selectAvatar($event)"
                   class="hidden">

            <template x-if="!avatar.name">
                <div class="py-1">
                    <i data-lucide="image" class="w-8 h-8 text-slate-400 mx-auto mb-2"></i>
                    <p class="text-sm text-slate-600 dark:text-slate-300 font-medium font-khmer">{{ $avatarPrompt }}</p>
                </div>
            </template>

            <template x-if="avatar.name">
                <div class="flex items-center gap-3.5 text-left">
                    <img :src="avatar.previewUrl"
                         alt="Avatar Preview"
                         class="w-16 h-16 rounded-xl object-cover object-top border border-slate-200 dark:border-slate-600 shadow-xs shrink-0 bg-white dark:bg-slate-900">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-100 truncate m-0" x-text="avatar.name"></p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-mono mt-0.5 mb-2" x-text="avatar.size"></p>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button"
                                    x-on:click.stop="$refs.avatarInput.click()"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold font-khmer bg-teal-50 dark:bg-teal-950/50 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-800 hover:bg-teal-100 dark:hover:bg-teal-900/60 transition-colors cursor-pointer">
                                <i data-lucide="refresh-cw" class="w-3 h-3"></i>
                                {{ __('Change') }}
                            </button>
                            <button type="button"
                                    x-on:click.stop="clearAvatar()"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold font-khmer bg-red-50 dark:bg-red-950/50 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-800 hover:bg-red-100 dark:hover:bg-red-900/60 transition-colors cursor-pointer">
                                <i data-lucide="x" class="w-3 h-3"></i>
                                {{ __('Remove') }}
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    @if($showCvUpload)
    {{-- ── Attachment Upload (CV / Certificate PDF) ── --}}
    <div>
        <label class="form-label block text-sm font-bold text-slate-900 dark:text-slate-100 mb-2 font-khmer">{{ __('ឯកសារភ្ជាប់ (CV / សញ្ញាបត្រ)') }}</label>
        <div x-on:click="if (!cv.name) $refs.cvInput.click()"
             :class="cv.name ? 'cursor-default border-teal-400 dark:border-teal-500/70' : 'cursor-pointer border-slate-300 dark:border-slate-600 hover:bg-slate-100 dark:hover:bg-slate-700/60'"
             class="border-2 border-dashed p-5 rounded-xl text-center bg-slate-50 dark:bg-slate-800/50 relative overflow-hidden transition-colors min-h-[126px] flex flex-col justify-center">
            <input type="file"
                   x-ref="cvInput"
                   name="cv_file"
                   accept="application/pdf,.pdf"
                   x-on:change="selectCv($event)"
                   class="hidden">

            <template x-if="!cv.name">
                <div class="py-1">
                    <i data-lucide="file" class="w-8 h-8 text-slate-400 mx-auto mb-2"></i>
                    <p class="text-sm text-slate-600 dark:text-slate-300 font-medium font-khmer">{{ $cvPrompt }}</p>
                </div>
            </template>

            <template x-if="cv.name">
                <div class="flex items-center gap-3.5 text-left">
                    <div class="w-12 h-14 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800/70 flex flex-col items-center justify-center shrink-0 text-red-600 dark:text-red-400">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                        <span class="text-[10px] font-bold tracking-wider mt-0.5 font-mono">PDF</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-100 truncate m-0" x-text="cv.name"></p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-mono mt-0.5 mb-2" x-text="cv.size"></p>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button"
                                    x-on:click.stop="$refs.cvInput.click()"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold font-khmer bg-teal-50 dark:bg-teal-950/50 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-800 hover:bg-teal-100 dark:hover:bg-teal-900/60 transition-colors cursor-pointer">
                                <i data-lucide="refresh-cw" class="w-3 h-3"></i>
                                {{ __('Change') }}
                            </button>
                            <button type="button"
                                    x-on:click.stop="clearCv()"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold font-khmer bg-red-50 dark:bg-red-950/50 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-800 hover:bg-red-100 dark:hover:bg-red-900/60 transition-colors cursor-pointer">
                                <i data-lucide="x" class="w-3 h-3"></i>
                                {{ __('Remove') }}
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
    @endif
</div>

<script>
function profileUploadFields() {
    return {
        avatar: { previewUrl: null, name: '', size: '' },
        cv: { name: '', size: '' },

        formatBytes(bytes) {
            if (!bytes && bytes !== 0) return '';
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / 1048576).toFixed(2) + ' MB';
        },

        refreshIcons() {
            this.$nextTick(() => {
                if (window.lucide) window.lucide.createIcons();
            });
        },

        selectAvatar(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            if (this.avatar.previewUrl) {
                URL.revokeObjectURL(this.avatar.previewUrl);
            }
            this.avatar = {
                previewUrl: URL.createObjectURL(file),
                name: file.name,
                size: this.formatBytes(file.size),
            };
            this.refreshIcons();
        },

        clearAvatar() {
            if (this.avatar.previewUrl) {
                URL.revokeObjectURL(this.avatar.previewUrl);
            }
            this.avatar = { previewUrl: null, name: '', size: '' };
            if (this.$refs.avatarInput) this.$refs.avatarInput.value = '';
            this.refreshIcons();
        },

        selectCv(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            this.cv = {
                name: file.name,
                size: this.formatBytes(file.size),
            };
            this.refreshIcons();
        },

        clearCv() {
            this.cv = { name: '', size: '' };
            if (this.$refs.cvInput) this.$refs.cvInput.value = '';
            this.refreshIcons();
        },
    };
}
</script>


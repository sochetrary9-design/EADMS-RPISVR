<script>
window.eadmsStudioUtils = {
    toKhmerNum(val) {
        const digits = ['០', '១', '២', '៣', '៤', '៥', '៦', '៧', '៨', '៩'];
        return String(val ?? '').replace(/[0-9]/g, d => digits[Number(d)]);
    },
    escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    },
    renderRichTextHtml(text, autoBoldQuotes = true, preserveLines = true, boldAsUnderlinedMuol = false) {
        let html = this.escapeHtml(text || '');
        html = html.replace(/\^\^([\s\S]+?)\^\^/g, '<span class="studio-font-muol">$1</span>');
        html = html.replace(/__([^_\r\n][\s\S]*?)__/g, '<span class="studio-font-muol underline underline-offset-4">$1</span>');
        if (boldAsUnderlinedMuol) {
            html = html.replace(/\*\*([\s\S]+?)\*\*/g, '<span class="studio-font-muol underline underline-offset-4">$1</span>');
        } else {
            html = html.replace(/\*\*([\s\S]+?)\*\*/g, '<strong class="font-bold">$1</strong>');
        }
        if (autoBoldQuotes) {
            html = html.replace(/“([^”\r\n]+)”/g, '“<strong class="font-bold">$1</strong>”');
            html = html.replace(/&quot;([^&\r\n]+)&quot;/g, '&quot;<strong class="font-bold">$1</strong>&quot;');
        }
        return preserveLines ? html.replace(/\r?\n/g, '<br>') : html;
    },
    splitStaffName(person) {
        const h = (person.honorific || '').trim();
        let n   = (person.name || '').trim();
        if (h && n.startsWith(h)) {
            n = n.slice(h.length).trimStart();
        }
        return { honorific: h, name: n };
    },
    wrapSelection(formObj, field, el, marker, defaultPlaceholder) {
        if (!el) return;
        const start = el.selectionStart ?? 0;
        const end   = el.selectionEnd ?? 0;
        const val   = String(formObj[field] || '');
        const len   = marker.length;
        if (start === end) {
            const snippet = marker + defaultPlaceholder + marker;
            formObj[field] = val.slice(0, start) + snippet + val.slice(end);
            setTimeout(() => { el.focus(); el.setSelectionRange(start + len, start + snippet.length - len); }, 10);
            return;
        }
        const selected = val.slice(start, end);
        if (selected.startsWith(marker) && selected.endsWith(marker) && selected.length > len * 2) {
            const inner = selected.slice(len, -len);
            formObj[field] = val.slice(0, start) + inner + val.slice(end);
            setTimeout(() => { el.focus(); el.setSelectionRange(start, start + inner.length); }, 10);
        } else {
            const wrapped = marker + selected + marker;
            formObj[field] = val.slice(0, start) + wrapped + val.slice(end);
            setTimeout(() => { el.focus(); el.setSelectionRange(start, start + wrapped.length); }, 10);
        }
    },
    toggleBold(formObj, field, el) {
        this.wrapSelection(formObj, field, el, '**', 'អក្សរដិត');
    },
    toggleMuol(formObj, field, el) {
        this.wrapSelection(formObj, field, el, '^^', 'តួនាទី/គោរមងារ');
    },
    toggleMuolUnderline(formObj, field, el) {
        this.wrapSelection(formObj, field, el, '__', 'អក្សរមូលមានបន្ទាត់');
    },
    splitLines(raw) {
        return String(raw || '').split(/\r?\n/).map(s => s.trim()).filter(Boolean);
    },
    normalizedCopyToLines(rawText) {
        const lines = this.splitLines(rawText);
        const hasArchive = lines.some(l => l.includes('កាលប្បវត្តិ'));
        if (!hasArchive) {
            lines.push('ឯកសារ កាលប្បវត្តិ');
        }
        return lines.map(l => (l.startsWith('-') || l.startsWith('–')) ? l : '- ' + l);
    },
    createPickerMethods(directory, listKey, defaultExtra = {}) {
        return {
            directory,
            uidCounter: 1,
            pickerOpen: false,
            pickerSearch: '',
            pickerDept: '',
            pickerSelectedIds: [],
            openPickerModal() {
                this.pickerSearch = '';
                this.pickerDept = '';
                this.pickerSelectedIds = [];
                this.pickerOpen = true;
            },
            filteredDirectory() {
                const q = this.pickerSearch.trim().toLowerCase();
                return this.directory.filter(u => {
                    const matchDept = !this.pickerDept || (u.department || '') === this.pickerDept;
                    const matchQ = !q ||
                        (u.name || '').toLowerCase().includes(q) ||
                        (u.position || '').toLowerCase().includes(q) ||
                        (u.department || '').toLowerCase().includes(q);
                    return matchDept && matchQ;
                });
            },
            toggleAllFiltered() {
                const visibleIds = this.filteredDirectory().map(u => String(u.user_id));
                const allSelected = visibleIds.length > 0 && visibleIds.every(id => this.pickerSelectedIds.includes(id));
                if (allSelected) {
                    this.pickerSelectedIds = this.pickerSelectedIds.filter(id => !visibleIds.includes(id));
                } else {
                    const set = new Set([...this.pickerSelectedIds, ...visibleIds]);
                    this.pickerSelectedIds = Array.from(set);
                }
            },
            confirmPickerSelection() {
                const existingNames = new Set(this[listKey].map(s => (s.name || '').trim().toLowerCase()));
                for (const id of this.pickerSelectedIds) {
                    const u = this.directory.find(item => String(item.user_id) === String(id));
                    if (!u || existingNames.has((u.name || '').trim().toLowerCase())) continue;
                    this[listKey].push({
                        _uid: ++this.uidCounter,
                        honorific: u.honorific || 'លោក',
                        name: u.name || '',
                        position: u.position || '',
                        department: u.department || '',
                        ...defaultExtra,
                    });
                }
                this.pickerOpen = false;
            },
            addManualRow() {
                this[listKey].push({
                    _uid: ++this.uidCounter,
                    honorific: 'លោក',
                    name: '',
                    position: '',
                    department: '',
                    ...defaultExtra,
                });
            },
            moveRow(index, delta) {
                const target = index + delta;
                if (target < 0 || target >= this[listKey].length) return;
                const copy = [...this[listKey]];
                const [item] = copy.splice(index, 1);
                copy.splice(target, 0, item);
                this[listKey] = copy;
            },
            removeRow(index) {
                this[listKey].splice(index, 1);
            },
        };
    }
};
</script>

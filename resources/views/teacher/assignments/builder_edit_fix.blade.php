{{-- Fixed Edit Modal Component --}}
<div x-data="{
    assignmentId: {{ $assignment->id }},
    ctx: @js($ctx),
    isOpen: false,
    currentQuestion: null,

    open(payload) {
        this.currentQuestion = payload;
        this.isOpen = true;
        this.$nextTick(() => {
            this.initModal();
        });
    },

    close() {
        this.isOpen = false;
        this.currentQuestion = null;
    },

    initModal() {
        const form = document.querySelector('.js-edit-form');
        if (!form || !this.currentQuestion) return;

        form.elements['prompt'].value = this.currentQuestion.prompt || '';
        form.elements['points'].value = this.currentQuestion.points || 1;
        form.elements['grading'].value = this.currentQuestion.grading || 'auto';
        form.elements['type'].value = this.currentQuestion.type || '';

        // Handle options for MCQ/TF
        const optWrap = document.querySelector('.js-options-wrapper');
        const optBox = document.querySelector('.js-options');

        if (this.currentQuestion.type === 'multiple_choice' || this.currentQuestion.type === 'true_false') {
            optWrap.classList.remove('hidden');
            optBox.innerHTML = '';

            const opts = Array.isArray(this.currentQuestion.options) && this.currentQuestion.options.length
                ? this.currentQuestion.options
                : (this.currentQuestion.type === 'true_false'
                    ? [{text:'True', is_correct:false},{text:'False', is_correct:false}]
                    : [{text:''},{text:''}]);

            opts.forEach(o => {
                const row = this.makeOptionRow(o.text || '', !!o.is_correct);
                optBox.appendChild(row);
            });
        } else {
            optWrap.classList.add('hidden');
            optBox.innerHTML = '';
        }
    },

    makeOptionRow(text = '', checked = false) {
        const div = document.createElement('div');
        div.className = 'flex items-center gap-2';
        div.innerHTML = `
            <input class="flex-1 rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm"
                   placeholder="Teks opsi" value="${text.replace(/"/g, '&quot;')}">
            <label class="text-sm flex items-center gap-1.5">
                <input type="radio" name="edit_correct" ${checked ? 'checked' : ''}> Benar
            </label>
            <button type="button" class="px-2 rounded-lg text-xs ring-1 ring-slate-900/10 js-remove-option">Hapus</button>
        `;

        // Add remove handler
        div.querySelector('.js-remove-option').addEventListener('click', () => {
            const rows = optBox.querySelectorAll('.flex.items-center.gap-2');
            if (rows.length > 2) {
                div.remove();
            }
        });

        return div;
    },

    async submit(e) {
        e.preventDefault();
        const form = document.querySelector('.js-edit-form');
        const errBox = document.querySelector('.js-error');

        errBox.classList.add('hidden');
        errBox.textContent = '';

        const prompt = form.elements['prompt'].value.trim();
        const points = parseInt(form.elements['points'].value || '1', 10);
        const grading = form.elements['grading'].value;

        if (!prompt) {
            errBox.textContent = 'Prompt tidak boleh kosong.';
            errBox.classList.remove('hidden');
            return;
        }
        if (points < 1) {
            errBox.textContent = 'Poin minimal 1.';
            errBox.classList.remove('hidden');
            return;
        }

        const fd = new FormData();
        fd.append('_method', 'PATCH');
        fd.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        fd.append('prompt', prompt);
        fd.append('points', String(points));
        fd.append('grading', grading);

        if (this.currentQuestion.type === 'multiple_choice' || this.currentQuestion.type === 'true_false') {
            const rows = Array.from(document.querySelectorAll('.js-options .flex.items-center.gap-2'));
            if (rows.length < 2) {
                errBox.textContent = 'Minimal 2 opsi.';
                errBox.classList.remove('hidden');
                return;
            }

            let correct = -1;
            rows.forEach((row, i) => {
                const text = row.querySelector('input[type="text"]').value.trim();
                const isC = row.querySelector('input[type="radio"]').checked;
                if (!text) {
                    correct = -2;
                }
                fd.append(`options[${i}][text]`, text);
                fd.append(`options[${i}][is_correct]`, Number(isC));
                if (isC) correct = i;
            });

            if (correct === -2) {
                errBox.textContent = 'Masih ada opsi kosong.';
                errBox.classList.remove('hidden');
                return;
            }
            if (correct < 0) {
                errBox.textContent = 'Pilih opsi benar.';
                errBox.classList.remove('hidden');
                return;
            }
        }

        const url = new URL(
            `{{ route('teacher.assignments.questions.update', ['assignment' => '__A__', 'question' => '__Q__']) }}`
                .replace('__A__', this.assignmentId)
                .replace('__Q__', this.currentQuestion.id)
        );

        Object.entries(this.ctx || {}).forEach(([k, v]) => {
            if (v) url.searchParams.set(k, v);
        });

        try {
            const res = await fetch(url, { method: 'POST', body: fd });
            if (!res.ok) throw new Error(await res.text() || 'Gagal menyimpan perubahan.');
            window.location.reload();
        } catch (error) {
            errBox.textContent = error?.message || 'Gagal menyimpan perubahan.';
            errBox.classList.remove('hidden');
        }
    }
}" @edit-question.window="open($event.detail)">

    {{-- Modal --}}
    <template x-if="isOpen">
        <div class="fixed inset-0 z-[80] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="close()"></div>
            <div class="relative w-full max-w-2xl rounded-2xl bg-white ring-1 ring-slate-900/10 overflow-hidden">
                <div class="px-5 py-3 border-b border-slate-900/10 flex items-center justify-between">
                    <h3 class="text-base font-semibold">Edit Soal</h3>
                    <button @click="close()" class="p-2 rounded-lg hover:bg-slate-100">✕</button>
                </div>

                <form @submit="submit($event)" class="js-edit-form">
                    <div class="p-5 space-y-4">
                        <div>
                            <label class="text-sm font-semibold">Pertanyaan / Perintah</label>
                            <textarea rows="4" name="prompt" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm" required></textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="text-sm font-semibold">Poin</label>
                                <input type="number" min="1" name="points" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm" required>
                            </div>
                            <div>
                                <label class="text-sm font-semibold">Penilaian</label>
                                <select name="grading" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm">
                                    <option value="auto">Otomatis</option>
                                    <option value="manual">Manual</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-sm font-semibold">Tipe Soal</label>
                                <input name="type" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm bg-slate-50" disabled>
                            </div>
                        </div>

                        <div class="js-options-wrapper hidden p-3 rounded-2xl bg-slate-50 ring-1 ring-slate-900/5">
                            <div class="flex items-center justify-between">
                                <div class="text-sm font-semibold">Opsi Jawaban</div>
                                <button type="button" @click="addOption()" class="px-2 py-1 rounded-md text-xs bg-[#C4A882] text-white hover:bg-[#EDE6DC]">+ Opsi</button>
                            </div>
                            <div class="mt-2 space-y-2 js-options"></div>
                        </div>

                        <div class="rounded-lg border border-[#D4C4B0] bg-[#F5EEE5] text-[#C49A72] text-sm px-3 py-2 hidden js-error"></div>
                    </div>

                    <div class="px-5 py-4 border-t border-slate-900/10 flex justify-end gap-2">
                        <button type="button" @click="close()" class="px-4 py-2.5 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] ring-1 ring-slate-900/10 text-sm font-semibold">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-2xl bg-brand-600 text-white font-semibold hover:bg-brand-500">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>

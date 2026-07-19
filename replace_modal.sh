#!/bin/bash

# This script will fix the builder.blade.php file by replacing the problematic Alpine.js section

BUILDER_FILE="/Applications/XAMPP/xamppfiles/htdocs/lenbee/resources/views/teacher/assignments/builder.blade.php"

# First, let's find the exact line numbers for the problematic section
echo "Searching for problematic Alpine.js section..."

# The problematic section starts around line 605 with "open(payload) {"
# and ends around line 814 with the closing </div>

# Let's extract lines before the problem
head -604 "$BUILDER_FILE" > /tmp/builder_clean_part.blade.php

# Now let's append the clean modal code
cat >> /tmp/builder_clean_part.blade.php << 'EOF'
{{-- ===== Simple Edit Modal ===== --}}
<div id="edit-modal-container"></div>

<script>
// Simple Edit Modal - No complex Alpine.js
let currentEditData = null;

function openEditModalDirect(id, type, grading, points, prompt, options) {
    currentEditData = { id, type, grading, points, prompt, options };

    const modalHtml = `
    <div id="edit-question-modal" class="fixed inset-0 z-[80] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeEditModal()"></div>
        <div class="relative w-full max-w-2xl rounded-2xl bg-white ring-1 ring-slate-900/10 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-900/10 flex items-center justify-between">
                <h3 class="text-base font-semibold">Edit Soal</h3>
                <button onclick="closeEditModal()" class="p-2 rounded-lg hover:bg-slate-100">✕</button>
            </div>
            <form onsubmit="submitEditForm(event)">
                <div class="p-5 space-y-4">
                    <div>
                        <label class="text-sm font-semibold">Pertanyaan / Perintah</label>
                        <textarea id="edit-prompt" rows="4" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm" required></textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="text-sm font-semibold">Poin</label>
                            <input type="number" id="edit-points" min="1" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm" required>
                        </div>
                        <div>
                            <label class="text-sm font-semibold">Penilaian</label>
                            <select id="edit-grading" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm">
                                <option value="auto">Otomatis</option>
                                <option value="manual">Manual</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-sm font-semibold">Tipe Soal</label>
                            <input id="edit-type" class="mt-1 w-full rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm bg-slate-50" disabled>
                        </div>
                    </div>
                    <div id="edit-options-wrapper" class="hidden p-3 rounded-2xl bg-slate-50 ring-1 ring-slate-900/5">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-semibold">Opsi Jawaban</div>
                            <button type="button" onclick="addEditOption()" class="px-2 py-1 rounded-md text-xs bg-indigo-600 text-white hover:bg-indigo-500">+ Opsi</button>
                        </div>
                        <div id="edit-options" class="mt-2 space-y-2"></div>
                    </div>
                    <div id="edit-error" class="rounded-lg border border-rose-300 bg-rose-50 text-rose-700 text-sm px-3 py-2 hidden"></div>
                </div>
                <div class="px-5 py-4 border-t border-slate-900/10 flex justify-end gap-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2.5 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 text-sm font-semibold">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-2xl bg-brand-600 text-white font-semibold hover:bg-brand-500">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>`;

    document.getElementById('edit-modal-container').innerHTML = modalHtml;

    // Populate form
    document.getElementById('edit-prompt').value = prompt || '';
    document.getElementById('edit-points').value = points || 1;
    document.getElementById('edit-grading').value = grading || 'auto';
    document.getElementById('edit-type').value = type || '';

    const optWrap = document.getElementById('edit-options-wrapper');
    const optBox = document.getElementById('edit-options');

    if (type === 'multiple_choice' || type === 'true_false') {
        optWrap.classList.remove('hidden');
        optBox.innerHTML = '';

        const opts = Array.isArray(options) && options.length
            ? options
            : (type === 'true_false'
                ? [{text:'True', is_correct:false},{text:'False', is_correct:false}]
                : [{text:''},{text:''}]);

        opts.forEach(o => {
            optBox.appendChild(createEditOptionRow(o.text || '', !!o.is_correct));
        });
    } else {
        optWrap.classList.add('hidden');
        optBox.innerHTML = '';
    }
}

function closeEditModal() {
    document.getElementById('edit-modal-container').innerHTML = '';
    currentEditData = null;
}

function createEditOptionRow(text, checked) {
    const div = document.createElement('div');
    div.className = 'flex items-center gap-2';
    const safeText = (text || '').replace(/"/g, '&quot;');
    div.innerHTML = `
        <input class="flex-1 rounded-lg bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px-12px rgba(0,0,0,.04)] ring-1 ring-slate-900/10 p-2 text-sm"
               placeholder="Teks opsi" value="${safeText}">
        <label class="text-sm flex items-center gap-1.5">
            <input type="radio" name="edit_correct" ${checked ? 'checked' : ''}> Benar
        </label>
        <button type="button" onclick="this.closest('.flex.items-center.gap-2').remove()" class="px-2 rounded-lg text-xs ring-1 ring-slate-900/10">Hapus</button>
    `;
    return div;
}

function addEditOption() {
    if (currentEditData && currentEditData.type === 'multiple_choice') {
        document.getElementById('edit-options').appendChild(createEditOptionRow('', false));
    }
}

async function submitEditForm(e) {
    e.preventDefault();
    const errBox = document.getElementById('edit-error');
    errBox.classList.add('hidden');
    errBox.textContent = '';

    const prompt = document.getElementById('edit-prompt').value.trim();
    const points = parseInt(document.getElementById('edit-points').value || '1', 10);
    const grading = document.getElementById('edit-grading').value;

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

    if (currentEditData.type === 'multiple_choice' || currentEditData.type === 'true_false') {
        const rows = Array.from(document.querySelectorAll('#edit-options .flex.items-center.gap-2'));
        if (rows.length < 2) {
            errBox.textContent = 'Minimal 2 opsi.';
            errBox.classList.remove('hidden');
            return;
        }

        let correct = -1;
        rows.forEach((row, i) => {
            const text = row.querySelector('input[type="text"]').value.trim();
            const isC = row.querySelector('input[type="radio"]').checked;
            if (!text) correct = -2;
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

    try {
        const assignmentId = {{ $assignment->id }};
        const url = '/teacher/assignments/' + assignmentId + '/questions/' + currentEditData.id;

        // Add context parameters
        const urlObj = new URL(url, window.location.origin);
        @php $ctx = request()->only(['classroom_id','student_id','program_id']); @endphp
        @php foreach (($ctx ?? []) as $k => $v): @endphp
            if ('{{ $v }}') urlObj.searchParams.set('{{ $k }}', '{{ $v }}');
        @php endforeach; @endphp

        const res = await fetch(urlObj, { method: 'POST', body: fd });
        if (!res.ok) throw new Error(await res.text() || 'Gagal menyimpan perubahan.');
        window.location.reload();
    } catch (error) {
        errBox.textContent = error?.message || 'Gagal menyimpan perubahan.';
        errBox.classList.remove('hidden');
    }
}
</script>
EOF

# Now let's get the lines after the problematic section (line 815 onwards)
tail -n +815 "$BUILDER_FILE" >> /tmp/builder_clean_part.blade.php

# Replace the original file
mv /tmp/builder_clean_part.blade.php "$BUILDER_FILE"

echo "Fixed! The problematic Alpine.js section has been replaced with clean JavaScript."
echo "Backup available at: $BUILDER_FILE.backup_before_fix"

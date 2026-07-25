@extends('layouts.app')

@section('content')
@php
 $selectedId = (int) old('student_id', 0);
 $selectedStudent = $students->firstWhere('id', $selectedId);
 $selectedParent = $selectedStudent?->parent;
 $issueDefault = old('issue_date', now()->toDateString());
 $dueDefault = old('due_date', now()->addDays(7)->toDateString());
@endphp

<div class="mb-6 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold tracking-tight">Buat Invoice</h1>
 <p class="text-sm text-gray-500">Tagihan resmi untuk siswa. Kategori bisa fleksibel sesuai kebutuhan.</p>
 </div>
 <a href="{{ route('owner.invoices.index') }}"
 class="inline-flex items-center h-10 px-4 rounded-2xl border border-gray-300 hover:bg-gray-50">
 Kembali
 </a>
</div>

@if ($students->isEmpty())
 <div class="bg-white border border-gray-200 rounded-2xl p-8 text-center">
 <p class="text-sm text-gray-600">Belum ada siswa yang bisa ditagihkan.</p>
 <div class="mt-4">
  <a href="{{ route('owner.students.create') }}"
  class="inline-flex items-center h-10 px-4 rounded-2xl bg-gray-900 text-white hover:bg-black">
  + Tambah Siswa
  </a>
 </div>
 </div>
@else
 <form method="POST" action="{{ route('owner.invoices.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
 @csrf

 <div class="lg:col-span-2 bg-white border border-gray-200 rounded-2xl p-6 space-y-4">
  <div>
  <label class="block text-sm text-gray-600 mb-1">Untuk Siswa</label>
  <select id="student_id" name="student_id" required
   class="w-full rounded-lg border-gray-300 focus:ring-0">
   <option value="" disabled {{ $selectedId ? '' : 'selected' }}>Pilih siswa</option>
   @foreach ($students as $s)
   <option value="{{ $s->id }}"
    data-student-name="{{ $s->name }}"
    data-student-email="{{ $s->email }}"
    data-student-wa="{{ $s->whatsapp }}"
    data-parent-name="{{ $s->parent?->name ?? '' }}"
    data-parent-wa="{{ $s->parent?->whatsapp ?? '' }}"
    @selected($selectedId === (int) $s->id)>
    {{ $s->name }} — {{ $s->email }}
   </option>
   @endforeach
  </select>
  @error('student_id') <p class="text-sm text-[#C49A72] mt-1">{{ $message }}</p> @enderror
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div>
   <label class="block text-sm text-gray-600 mb-1">Kategori Pembayaran</label>
   <input type="text" name="category" list="category-list"
    value="{{ old('category') }}"
    placeholder="Contoh: SPP, Ujian, Seragam"
    class="w-full rounded-lg border-gray-300 focus:ring-0">
   <datalist id="category-list">
   @foreach ($categories ?? [] as $cat)
    <option value="{{ $cat }}"></option>
   @endforeach
   </datalist>
   @error('category') <p class="text-sm text-[#C49A72] mt-1">{{ $message }}</p> @enderror
  </div>

  <div>
   <label class="block text-sm text-gray-600 mb-1">Tanggal Terbit</label>
   <input type="date" name="issue_date" value="{{ $issueDefault }}"
    class="w-full rounded-lg border-gray-300 focus:ring-0">
   @error('issue_date') <p class="text-sm text-[#C49A72] mt-1">{{ $message }}</p> @enderror
  </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div>
   <label class="block text-sm text-gray-600 mb-1">Jatuh Tempo</label>
   <input type="date" id="due_date" name="due_date" value="{{ $dueDefault }}" required
    class="w-full rounded-lg border-gray-300 focus:ring-0">
   @error('due_date') <p class="text-sm text-[#C49A72] mt-1">{{ $message }}</p> @enderror
  </div>
  <div>
   <label class="block text-sm text-gray-600 mb-1">Nominal</label>
   <input type="number" id="amount" name="amount" min="0" step="0.01" required
    value="{{ old('amount') }}"
    class="w-full rounded-lg border-gray-300 focus:ring-0"
    placeholder="Masukkan nominal utama">
   @error('amount') <p class="text-sm text-[#C49A72] mt-1">{{ $message }}</p> @enderror
  </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div>
   <label class="block text-sm text-gray-600 mb-1">Pajak / Biaya Tambahan</label>
   <input type="number" id="tax_amount" name="tax_amount" min="0" step="0.01"
    value="{{ old('tax_amount', 0) }}"
    class="w-full rounded-lg border-gray-300 focus:ring-0"
    placeholder="Opsional">
   @error('tax_amount') <p class="text-sm text-[#C49A72] mt-1">{{ $message }}</p> @enderror
  </div>
  <div>
   <label class="block text-sm text-gray-600 mb-1">Deskripsi Singkat</label>
   <input type="text" name="description" value="{{ old('description') }}"
    class="w-full rounded-lg border-gray-300 focus:ring-0"
    placeholder="Contoh: Tagihan SPP April">
   @error('description') <p class="text-sm text-[#C49A72] mt-1">{{ $message }}</p> @enderror
  </div>
  </div>

  <div>
  <label class="block text-sm text-gray-600 mb-1">Catatan Internal (opsional)</label>
  <textarea name="notes" rows="4" class="w-full rounded-lg border-gray-300 focus:ring-0"
    placeholder="Catatan untuk admin/owner, tidak terlihat oleh siswa">{{ old('notes') }}</textarea>
  @error('notes') <p class="text-sm text-[#C49A72] mt-1">{{ $message }}</p> @enderror
  </div>

  <div class="pt-2 flex items-center gap-2">
  <a href="{{ route('owner.invoices.index') }}"
   class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-50">Batal</a>
  <button type="submit"
   class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-black">Simpan Invoice</button>
  </div>
 </div>

 <div class="bg-white border border-gray-200 rounded-2xl p-6 space-y-4 h-fit">
  <div>
  <h3 class="font-semibold text-gray-900">Ringkasan</h3>
  <p class="text-xs text-gray-500">Total dihitung otomatis dari nominal + pajak.</p>
  </div>
  <div class="grid grid-cols-2 gap-3">
  <div class="rounded-2xl border border-gray-200 p-3">
   <div class="text-xs text-gray-500">Total</div>
   <div id="total_preview" class="text-lg font-semibold text-gray-900">Rp 0</div>
  </div>
  <div class="rounded-2xl border border-gray-200 p-3">
   <div class="text-xs text-gray-500">Jatuh Tempo</div>
   <div id="due_preview" class="text-sm font-semibold text-gray-900">-</div>
  </div>
  </div>

  <div class="rounded-2xl border border-gray-200 p-4 space-y-2">
  <div class="text-xs text-gray-500">Penerima</div>
  <div class="text-sm text-gray-900 font-semibold" id="student_name">{{ $selectedStudent?->name ?? '-' }}</div>
  <div class="text-xs text-gray-500" id="student_email">{{ $selectedStudent?->email ?? '-' }}</div>
  <div class="text-xs text-gray-500">WA: <span id="student_wa">{{ $selectedStudent?->whatsapp ?? 'Belum ada' }}</span></div>
  <div class="border-t border-gray-100 pt-2 mt-2">
   <div class="text-xs text-gray-500">Orang Tua</div>
   <div class="text-sm text-gray-900 font-semibold" id="parent_name">{{ $selectedParent?->name ?? '-' }}</div>
   <div class="text-xs text-gray-500">WA: <span id="parent_wa">{{ $selectedParent?->whatsapp ?? 'Belum ada' }}</span></div>
  </div>
  </div>

  <div class="text-xs text-gray-500">
  Pastikan nomor WhatsApp siswa/orang tua tersedia agar pengingat dapat dikirim.
  </div>
 </div>
 </form>
@endif
@endsection

@push('head')
<script>
document.addEventListener('DOMContentLoaded', function () {
 const amount = document.getElementById('amount');
 const tax = document.getElementById('tax_amount');
 const totalPreview = document.getElementById('total_preview');
 const due = document.getElementById('due_date');
 const duePreview = document.getElementById('due_preview');

 const studentSelect = document.getElementById('student_id');
 const studentName = document.getElementById('student_name');
 const studentEmail = document.getElementById('student_email');
 const studentWa = document.getElementById('student_wa');
 const parentName = document.getElementById('parent_name');
 const parentWa = document.getElementById('parent_wa');

 const fmt = (n) => new Intl.NumberFormat('id-ID').format(n || 0);
 const fmtDate = (val) => {
 if (!val) return '-';
 const parts = val.split('-');
 if (parts.length !== 3) return val;
 return parts[2] + '/' + parts[1] + '/' + parts[0];
 };

 const updateTotal = () => {
 const a = parseFloat(amount?.value || '0') || 0;
 const t = parseFloat(tax?.value || '0') || 0;
 totalPreview.textContent = 'Rp ' + fmt(a + t);
 };

 const updateDue = () => {
 duePreview.textContent = fmtDate(due?.value || '');
 };

 const updateStudent = () => {
 if (!studentSelect || studentSelect.selectedIndex < 0) return;
 const opt = studentSelect.options[studentSelect.selectedIndex];
 if (!opt) return;
 studentName.textContent = opt.dataset.studentName || '-';
 studentEmail.textContent = opt.dataset.studentEmail || '-';
 studentWa.textContent = opt.dataset.studentWa || 'Belum ada';
 parentName.textContent = opt.dataset.parentName || '-';
 parentWa.textContent = opt.dataset.parentWa || 'Belum ada';
 };

 amount && amount.addEventListener('input', updateTotal);
 tax && tax.addEventListener('input', updateTotal);
 due && due.addEventListener('change', updateDue);
 studentSelect && studentSelect.addEventListener('change', updateStudent);

 updateTotal();
 updateDue();
 updateStudent();
});
</script>
@endpush

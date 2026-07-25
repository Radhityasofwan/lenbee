{{-- Teacher Schedules Calendar --}}
@extends('layouts.app')

@section('title', 'Kalender Jadwal')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css">
<style>
  /* ===== CUSTOM CALENDAR STYLES ===== */
  .fc {
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
  }

  .fc-toolbar-title {
    font-size: 1.5rem !important;
    font-weight: 800 !important;
    color: #4A3728;
  }

  .fc-button {
    background: var(--grad-oak-walnut) !important;
    border: none !important;
    border-radius: 0.75rem !important;
    font-weight: 700 !important;
    padding: 0.5rem 1.25rem !important;
    transition: all 0.2s !important;
  }

  .fc-button:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(196, 168, 130, 0.4) !important;
  }

  .fc-button-active {
    background: var(--grad-walnut-maple) !important;
  }

  .fc-daygrid-day {
    padding: 0.5rem !important;
  }

  .fc-daygrid-day-number {
    font-weight: 700 !important;
    color: #6B5B4A !important;
    font-size: 0.875rem !important;
  }

  .fc-event {
    border: none !important;
    border-radius: 0.5rem !important;
    padding: 0.375rem 0.625rem !important;
    font-size: 0.75rem !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    transition: all 0.2s !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1) !important;
  }

  .fc-event:hover {
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15) !important;
    z-index: 100 !important;
  }

  .fc-event.completed {
    background: var(--grad-maple-cherry) !important;
  }

  .fc-event.completed.paid {
    background: var(--grad-maple-cherry) !important;
  }

  .fc-event.completed.unpaid {
    background: var(--grad-maple-cherry) !important;
  }

  .fc-event.scheduled {
    background: var(--grad-oak-walnut) !important;
  }

  .fc-day-today {
    background: linear-gradient(135deg, #F8F3EC, #F5F0EA) !important;
  }

  .fc-col-header-cell {
    padding: 0.75rem 0.5rem !important;
  }

  .fc-col-header-text {
    font-weight: 700 !important;
    color: #8B7355 !important;
    text-transform: uppercase !important;
    font-size: 0.75rem !important;
    letter-spacing: 0.05em !important;
  }

  /* Modal Styles */
  .modal-overlay {
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
  }

  .modal-content {
    animation: modalSlideIn 0.3s ease-out;
  }

  @keyframes modalSlideIn {
    from {
      opacity: 0;
      transform: translateY(-20px) scale(0.95);
    }
    to {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  .status-badge {
    font-size: 0.7rem;
    padding: 0.25rem 0.625rem;
    border-radius: 9999px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .invoice-badge {
    font-size: 0.65rem;
    padding: 0.125rem 0.5rem;
    border-radius: 0.375rem;
    font-weight: 600;
  }
</style>
@endpush

@section('content')
<div x-data="calendarApp()" x-init="initCalendar()" class="space-y-6">

  {{-- HEADER --}}
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-extrabold text-slate-800 flex items-center gap-2">
        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
          <line x1="16" y1="2" x2="16" y2="6"/>
          <line x1="8" y1="2" x2="8" y2="6"/>
          <line x1="3" y1="10" x2="21" y2="10"/>
        </svg>
        Kalender Jadwal
      </h1>
      <p class="text-sm text-slate-500 mt-1">Kelola jadwal les privat dalam tampilan kalender</p>
    </div>
    <div class="flex gap-2">
      <a href="{{ route('teacher.schedules.index') }}"
       class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-white border-2 border-[#f0ece6] text-sm font-bold hover:bg-slate-50 transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="8" y1="6" x2="21" y2="6"/>
          <line x1="8" y1="12" x2="21" y2="12"/>
          <line x1="8" y1="18" x2="21" y2="18"/>
          <line x1="3" y1="6" x2="3.01" y2="6"/>
          <line x1="3" y1="12" x2="3.01" y2="12"/>
          <line x1="3" y1="18" x2="3.01" y2="18"/>
        </svg>
        List
      </a>
      <a href="{{ route('teacher.schedules.create') }}"
       class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl text-white font-bold shadow-md hover:shadow-lg transition-all text-sm"
       style="background:var(--grad-oak-walnut)">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="12" y1="5" x2="12" y2="19"/>
          <line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Jadwal Baru
      </a>
    </div>
  </div>

  {{-- LEGEND --}}
  <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4 flex flex-wrap items-center gap-4">
    <div class="text-xs font-bold text-slate-500 uppercase tracking-wide">Legend:</div>
    <div class="flex items-center gap-2">
      <div class="w-4 h-4 rounded" style="background:var(--grad-oak-walnut)"></div>
      <span class="text-sm text-slate-700">Terjadwal</span>
    </div>
    <div class="flex items-center gap-2">
      <div class="w-4 h-4 rounded" style="background:var(--grad-maple-cherry)"></div>
      <span class="text-sm text-slate-700">Selesai (Lunas)</span>
    </div>
    <div class="flex items-center gap-2">
      <div class="w-4 h-4 rounded" style="background:var(--grad-maple-cherry)"></div>
      <span class="text-sm text-slate-700">Selesai (Belum Bayar)</span>
    </div>
  </div>

  {{-- CALENDAR --}}
  <div class="bg-white rounded-3xl ring-1 ring-slate-900/10 p-6 shadow-xl">
    <div id="calendar" class="min-h-[600px]"></div>
  </div>

  {{-- MODAL DETAIL --}}
  <div x-show="selectedEvent" x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 flex items-center justify-center p-4"
       style="display: none;">
    <div class="modal-overlay absolute inset-0" @click="selectedEvent = null"></div>
    <div class="modal-content relative bg-white rounded-3xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
      <div class="p-6">
        {{-- Header --}}
        <div class="flex items-start justify-between mb-4">
          <div>
            <h3 class="text-xl font-extrabold text-slate-800" x-text="selectedEvent?.title"></h3>
            <p class="text-sm text-slate-500 mt-1">
              <svg class="w-4 h-4 inline mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
              </svg>
              <span x-text="formatDateTime(selectedEvent?.start)"></span>
              <span x-show="selectedEvent?.end"> — </span>
              <span x-text="formatDateTime(selectedEvent?.end)"></span>
            </p>
          </div>
          <button @click="selectedEvent = null" class="text-slate-400 hover:text-slate-600 transition">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="18" y1="6" x2="6" y2="18"/>
              <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
          </button>
        </div>

        {{-- Status Badges --}}
        <div class="flex flex-wrap gap-2 mb-4">
          <span class="status-badge"
                :class="selectedEvent?.extendedProps?.isCompleted ? 'bg-[#EDE6DC] text-[#6B8A6B]' : 'bg-[#EDE6DC] text-[#7A6548]'"
                x-text="selectedEvent?.extendedProps?.isCompleted ? 'Selesai' : 'Terjadwal'"></span>
          <span class="status-badge"
                :class="selectedEvent?.extendedProps?.type === 'online' ? 'bg-[#EDE6DC] text-[#7A6548]' : 'bg-[#F5EEE5] text-[#7A6548]'"
                x-text="selectedEvent?.extendedProps?.type === 'online' ? 'Online' : 'Offline'"></span>
          <span x-show="selectedEvent?.extendedProps?.hasInvoice" class="invoice-badge"
                :class="selectedEvent?.extendedProps?.isPaid ? 'bg-[#EDE6DC] text-[#6B8A6B]' : 'bg-[#F5EEE5] text-[#C49A72]'"
                x-text="selectedEvent?.extendedProps?.isPaid ? 'Lunas' : 'Belum Bayar'"></span>
        </div>

        {{-- Details --}}
        <div class="space-y-3">
          <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
            <span class="text-sm text-slate-600">Siswa</span>
            <span class="text-sm font-bold text-slate-800" x-text="selectedEvent?.extendedProps?.studentName"></span>
          </div>
          <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
            <span class="text-sm text-slate-600">Durasi</span>
            <span class="text-sm font-bold text-slate-800" x-text="selectedEvent?.extendedProps?.duration + ' jam'"></span>
          </div>
          <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
            <span class="text-sm text-slate-600">Tarif / Jam</span>
            <span class="text-sm font-bold text-[#6B8A6B]" x-text="'Rp ' + formatNumber(selectedEvent?.extendedProps?.hourlyRate)"></span>
          </div>
          <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
            <span class="text-sm text-slate-600">Total Biaya</span>
            <span class="text-sm font-bold text-slate-800" x-text="'Rp ' + formatNumber(selectedEvent?.extendedProps?.totalFee)"></span>
          </div>
          <div x-show="selectedEvent?.extendedProps?.invoiceNumber" class="flex items-center justify-between p-3 rounded-xl bg-[#F0EAE4]">
            <span class="text-sm text-[#C4A882]">Invoice</span>
            <span class="text-sm font-bold text-[#7A6548]" x-text="selectedEvent?.extendedProps?.invoiceNumber"></span>
          </div>
        </div>

        {{-- Actions --}}
        <div class="flex gap-2 mt-6">
          <a :href="'/teacher/schedules/' + selectedEvent?.id"
           class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-sm font-bold bg-white border-2 border-slate-200 hover:bg-slate-50 transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
            Detail
          </a>
          <a x-show="!selectedEvent?.extendedProps?.isCompleted"
             :href="'/teacher/schedules/' + selectedEvent?.id + '/edit'"
             class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-sm font-bold bg-white border-2 border-slate-200 hover:bg-slate-50 transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
              <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
            Edit
          </a>
        </div>
      </div>
    </div>
  </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script>
function calendarApp() {
  return {
    calendar: null,
    selectedEvent: null,

    initCalendar() {
      const calendarEl = document.getElementById('calendar');
      const dataUrl = '{{ route('teacher.schedules.calendar') }}';

      this.calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        locale: 'id',
        timeZone: 'local',
        eventTimeFormat: {
          hour: '2-digit',
          minute: '2-digit',
          hour12: false
        },
        events: function(info, successCallback, failureCallback) {
          const start = info.startStr.split('T')[0];
          const end = info.endStr.split('T')[0];

          fetch(dataUrl + '?start=' + start + '&end=' + end, {
            headers: {
              'Accept': 'application/json'
            }
          })
          .then(response => response.json())
          .then(events => {
            // Add CSS classes based on status
            events.forEach(event => {
              event.className = [];
              if (event.extendedProps.isCompleted) {
                event.className.push('completed');
                if (event.extendedProps.isPaid) {
                  event.className.push('paid');
                } else {
                  event.className.push('unpaid');
                }
              } else {
                event.className.push('scheduled');
              }
            });
            successCallback(events);
          })
          .catch(error => failureCallback(error));
        },
        eventClick: (info) => {
          info.jsEvent.preventDefault();
          this.selectedEvent = {
            id: info.event.id,
            title: info.event.title,
            start: info.event.start,
            end: info.event.end,
            extendedProps: info.event.extendedProps
          };
        },
        editable: false,
        dayMaxEvents: 3,
        navLinks: true,
        nowIndicator: true,
      });

      this.calendar.render();
    },

    formatDateTime(dateStr) {
      if (!dateStr) return '';
      const date = new Date(dateStr);
      const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      };
      return date.toLocaleDateString('id-ID', options);
    },

    formatNumber(num) {
      if (!num) return '0';
      return new Intl.NumberFormat('id-ID').format(num);
    }
  };
}
</script>
@endpush
@endsection

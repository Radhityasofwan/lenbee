{{-- Student Schedules Calendar — Colorful, Powerful, Eye-Catching --}}
@extends('layouts.app')

@section('title', 'Kalender Jadwal')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css">
<style>
  /* ===== IMPORT FONTS ===== */
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

  /* ===== ROOT VARIABLES ===== */
  :root {
    --cal-brand: #6366F1;
    --cal-brand-2: #8B5CF6;
    --cal-amber: #F59E0B;
    --cal-rose: #F43F5E;
    --cal-cyan: #06B6D4;
    --cal-emerald: #10B981;
    --cal-orange: #F97316;
    --cal-pink: #EC4899;
    --cal-blue: #3B82F6;
  }

  /* ===== CALENDAR CONTAINER ===== */
  .calendar-wrapper {
    font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
  }

  .calendar-wrapper .fc {
    font-family: inherit;
  }

  /* ===== TOOLBAR ===== */
  .calendar-wrapper .fc-toolbar-title {
    font-size: 1.4rem !important;
    font-weight: 800 !important;
    background: linear-gradient(135deg, #6366F1, #EC4899, #F97316);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: -0.02em;
  }

  .calendar-wrapper .fc-button {
    background: linear-gradient(135deg, #6366F1, #8B5CF6) !important;
    border: none !important;
    border-radius: 0.75rem !important;
    font-weight: 700 !important;
    padding: 0.5rem 1.25rem !important;
    font-size: 0.8rem !important;
    text-transform: none !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    box-shadow: 0 2px 8px rgba(99, 102, 241, 0.25) !important;
  }

  .calendar-wrapper .fc-button:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4) !important;
  }

  .calendar-wrapper .fc-button-active {
    background: linear-gradient(135deg, #EC4899, #F43F5E) !important;
    box-shadow: 0 4px 14px rgba(236, 72, 153, 0.4) !important;
  }

  .calendar-wrapper .fc-today-button {
    background: linear-gradient(135deg, #F97316, #F59E0B) !important;
  }

  /* ===== DAY CELLS ===== */
  .calendar-wrapper .fc-daygrid-day {
    transition: all 0.2s ease;
  }

  .calendar-wrapper .fc-daygrid-day:hover {
    background: rgba(99, 102, 241, 0.03) !important;
  }

  .calendar-wrapper .fc-daygrid-day-number {
    font-weight: 700 !important;
    color: #4B5563 !important;
    font-size: 0.9rem !important;
    transition: all 0.2s;
  }

  .calendar-wrapper .fc-day-today {
    background: linear-gradient(135deg, #EEF2FF, #E0E7FF, #FCE7F3) !important;
    border: 2px solid #C7D2FE !important;
    border-radius: 8px;
  }

  .calendar-wrapper .fc-day-today .fc-daygrid-day-number {
    background: linear-gradient(135deg, #6366F1, #EC4899);
    color: white !important;
    border-radius: 50%;
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-top: 2px;
  }

  /* ===== HEADER CELLS ===== */
  .calendar-wrapper .fc-col-header-cell {
    padding: 1rem 0.5rem !important;
    background: linear-gradient(180deg, #F8FAFC, #F1F5F9) !important;
    border-bottom: 2px solid #E2E8F0 !important;
  }

  .calendar-wrapper .fc-col-header-cell-cushion {
    font-weight: 800 !important;
    color: #64748B !important;
    text-transform: uppercase !important;
    font-size: 0.7rem !important;
    letter-spacing: 0.08em !important;
    text-decoration: none !important;
  }

  /* ===== EVENTS ===== */
  .calendar-wrapper .fc-event {
    border: none !important;
    border-radius: 0.6rem !important;
    padding: 0.3rem 0.55rem !important;
    font-size: 0.72rem !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12) !important;
    position: relative;
    overflow: hidden;
  }

  .calendar-wrapper .fc-event::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.2), transparent);
    border-radius: inherit;
  }

  .calendar-wrapper .fc-event:hover {
    transform: translateY(-3px) scale(1.03) !important;
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2) !important;
    z-index: 100 !important;
    filter: brightness(1.1);
  }

  /* Event color variants */
  .calendar-wrapper .fc-event.event-scheduled {
    background: linear-gradient(135deg, #6366F1, #8B5CF6) !important;
  }

  .calendar-wrapper .fc-event.event-online {
    background: linear-gradient(135deg, #06B6D4, #3B82F6) !important;
  }

  .calendar-wrapper .fc-event.event-offline {
    background: linear-gradient(135deg, #F97316, #F59E0B) !important;
  }

  .calendar-wrapper .fc-event.event-completed-paid {
    background: linear-gradient(135deg, #059669, #10B981) !important;
  }

  .calendar-wrapper .fc-event.event-completed-unpaid {
    background: linear-gradient(135deg, #F43F5E, #EC4899) !important;
  }

  .calendar-wrapper .fc-event.event-cancelled {
    background: linear-gradient(135deg, #9CA3AF, #6B7280) !important;
    opacity: 0.6;
    text-decoration: line-through;
  }

  /* ===== NOW INDICATOR ===== */
  .calendar-wrapper .fc-now-indicator {
    border-color: #EC4899 !important;
    border-width: 2px !important;
  }

  .calendar-wrapper .fc-now-indicator-arrow {
    border-top-color: #EC4899 !important;
  }

  /* ===== SCROLLBAR ===== */
  .calendar-wrapper .fc-scroller::-webkit-scrollbar {
    width: 6px;
  }

  .calendar-wrapper .fc-scroller::-webkit-scrollbar-track {
    background: #F1F5F9;
    border-radius: 3px;
  }

  .calendar-wrapper .fc-scroller::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #6366F1, #8B5CF6);
    border-radius: 3px;
  }

  /* ===== MODAL ===== */
  .modal-overlay {
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(8px);
  }

  .modal-content {
    animation: modalSlideUp 0.35s cubic-bezier(0.4, 0, 0.2, 1);
  }

  @keyframes modalSlideUp {
    from {
      opacity: 0;
      transform: translateY(40px) scale(0.92);
    }
    to {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  /* ===== BADGES ===== */
  .status-pill {
    font-size: 0.68rem;
    padding: 0.3rem 0.75rem;
    border-radius: 9999px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    transition: all 0.2s;
  }

  .status-pill:hover {
    transform: scale(1.05);
  }

  /* ===== PULSE ANIMATION ===== */
  @keyframes pulse-ring {
    0% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.5); }
    70% { box-shadow: 0 0 0 12px rgba(99, 102, 241, 0); }
    100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0); }
  }

  .pulse-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
    animation: pulse-ring 2s infinite;
  }

  /* ===== SHIMMER EFFECT ON LOADING ===== */
  @keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
  }

  .loading-shimmer {
    background: linear-gradient(90deg, #F1F5F9, #E2E8F0, #F1F5F9);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
  }

  /* ===== DAY MAX EVENTS POPOVER ===== */
  .calendar-wrapper .fc-more-popover {
    border-radius: 1rem !important;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
    border: none !important;
  }

  .calendar-wrapper .fc-popover-header {
    background: linear-gradient(135deg, #6366F1, #8B5CF6) !important;
    color: white !important;
    border-radius: 1rem 1rem 0 0 !important;
    padding: 0.75rem 1rem !important;
  }

  /* ===== RESPONSIVE ===== */
  @media (max-width: 640px) {
    .calendar-wrapper .fc-toolbar {
      flex-direction: column !important;
      gap: 0.75rem !important;
    }
    .calendar-wrapper .fc-toolbar-title {
      font-size: 1.1rem !important;
    }
    .calendar-wrapper .fc-button {
      padding: 0.35rem 0.75rem !important;
      font-size: 0.7rem !important;
    }
  }
</style>
@endpush

@section('content')
<div x-data="studentCalendar()" x-init="init()" class="calendar-wrapper space-y-6">

  {{-- ===== HEADER ===== --}}
  <div class="relative overflow-hidden bg-white rounded-3xl ring-1 ring-slate-900/10 p-6 sm:p-8 shadow-xl">
    {{-- Decorative background --}}
    <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-bl from-indigo-100 via-purple-50 to-pink-50 rounded-full -translate-y-1/2 translate-x-1/4 opacity-60"></div>
    <div class="absolute bottom-0 left-0 w-48 h-48 bg-gradient-to-tr from-amber-50 via-orange-50 to-rose-50 rounded-full translate-y-1/3 -translate-x-1/4 opacity-50"></div>

    <div class="relative flex flex-wrap items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold flex items-center gap-3">
          <span class="relative">
            <span class="absolute inset-0 bg-gradient-to-r from-indigo-400 to-purple-400 rounded-xl blur-lg opacity-50"></span>
            <span class="relative inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white shadow-xl">
              <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
              </svg>
            </span>
          </span>
          <span>
            <span class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">Kalender Jadwal</span>
            <span class="block text-sm font-medium text-slate-400 mt-0.5">Pantau semua jadwal lesmu dalam satu tampilan</span>
          </span>
        </h1>
      </div>

      <div class="flex items-center gap-2 flex-wrap">
        {{-- Live indicator --}}
        <div class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-full bg-emerald-50 border border-emerald-200">
          <span class="pulse-dot bg-emerald-500"></span>
          <span class="text-xs font-bold text-emerald-700">Live</span>
        </div>

        <a href="{{ route('student.schedules.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border-2 border-slate-200 text-sm font-bold text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition-all shadow-sm">
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="8" y1="6" x2="21" y2="6"/>
            <line x1="8" y1="12" x2="21" y2="12"/>
            <line x1="8" y1="18" x2="21" y2="18"/>
            <line x1="3" y1="6" x2="3.01" y2="6"/>
            <line x1="3" y1="12" x2="3.01" y2="12"/>
            <line x1="3" y1="18" x2="3.01" y2="18"/>
          </svg>
          Tampilan List
        </a>
      </div>
    </div>
  </div>

  {{-- ===== STATS ROW ===== --}}
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" x-data="statsData()" x-init="fetchStats()">
    <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4 flex items-center gap-3 shadow-sm hover:shadow-md transition-all">
      <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center text-white shadow-lg">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/></svg>
      </div>
      <div>
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Jadwal</p>
        <p class="text-xl font-extrabold text-slate-800" x-text="stats.total">—</p>
      </div>
    </div>
    <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4 flex items-center gap-3 shadow-sm hover:shadow-md transition-all">
      <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-white shadow-lg">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><polyline points="20 6 9 17 4 12"/></svg>
      </div>
      <div>
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Selesai</p>
        <p class="text-xl font-extrabold text-slate-800" x-text="stats.completed">—</p>
      </div>
    </div>
    <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4 flex items-center gap-3 shadow-sm hover:shadow-md transition-all">
      <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-gradient-to-br from-violet-400 to-violet-600 flex items-center justify-center text-white shadow-lg">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      </div>
      <div>
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Mendatang</p>
        <p class="text-xl font-extrabold text-slate-800" x-text="stats.upcoming">—</p>
      </div>
    </div>
    <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4 flex items-center gap-3 shadow-sm hover:shadow-md transition-all">
      <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white shadow-lg">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
      </div>
      <div>
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Bulan Ini</p>
        <p class="text-xl font-extrabold text-slate-800" x-text="stats.thisMonth">—</p>
      </div>
    </div>
  </div>

  {{-- ===== COLORFUL LEGEND ===== --}}
  <div class="bg-white rounded-2xl ring-1 ring-slate-900/10 p-4 sm:p-5 shadow-sm">
    <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
      <span class="text-xs font-extrabold text-slate-400 uppercase tracking-widest">Legenda</span>
      <div class="flex items-center gap-2">
        <span class="w-4 h-4 rounded-md bg-gradient-to-br from-indigo-500 to-purple-500 shadow-md"></span>
        <span class="text-xs font-semibold text-slate-600">Terjadwal (Online)</span>
      </div>
      <div class="flex items-center gap-2">
        <span class="w-4 h-4 rounded-md bg-gradient-to-br from-orange-500 to-amber-500 shadow-md"></span>
        <span class="text-xs font-semibold text-slate-600">Terjadwal (Offline)</span>
      </div>
      <div class="flex items-center gap-2">
        <span class="w-4 h-4 rounded-md bg-gradient-to-br from-emerald-600 to-emerald-400 shadow-md"></span>
        <span class="text-xs font-semibold text-slate-600">Selesai (Lunas)</span>
      </div>
      <div class="flex items-center gap-2">
        <span class="w-4 h-4 rounded-md bg-gradient-to-br from-rose-500 to-pink-500 shadow-md"></span>
        <span class="text-xs font-semibold text-slate-600">Selesai (Belum Bayar)</span>
      </div>
      <div class="flex items-center gap-2">
        <span class="w-4 h-4 rounded-md bg-gradient-to-br from-gray-400 to-gray-500 shadow-md opacity-50"></span>
        <span class="text-xs font-semibold text-slate-600">Dibatalkan</span>
      </div>
    </div>
  </div>

  {{-- ===== CALENDAR CARD ===== --}}
  <div class="relative bg-white rounded-3xl ring-1 ring-slate-900/10 p-4 sm:p-6 shadow-xl overflow-hidden">
    {{-- Top accent bar --}}
    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-indigo-500 via-purple-500 via-pink-500 via-orange-500 to-amber-500"></div>

    <div id="calendar" class="min-h-[650px]"></div>
  </div>

  {{-- ===== EVENT DETAIL MODAL ===== --}}
  <div x-show="selectedEvent"
       x-transition:enter="transition ease-out duration-300"
       x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 flex items-center justify-center p-4"
       style="display: none;">

    <div class="modal-overlay absolute inset-0" @click="selectedEvent = null"></div>

    <div class="modal-content relative bg-white rounded-3xl shadow-2xl max-w-md w-full max-h-[85vh] overflow-y-auto ring-1 ring-black/5">
      {{-- Modal accent --}}
      <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r"
           :class="modalAccentClass()"></div>

      <div class="p-6">
        {{-- Header --}}
        <div class="flex items-start justify-between mb-5">
          <div class="flex-1 min-w-0">
            <h3 class="text-xl font-extrabold text-slate-800 leading-tight"
                x-text="selectedEvent?.title"></h3>
            <div class="flex items-center gap-1.5 mt-1.5 text-sm text-slate-500">
              <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
              </svg>
              <span x-text="formatDateTime(selectedEvent?.start)"></span>
              <span x-show="selectedEvent?.end"> — </span>
              <span x-text="selectedEvent?.end ? formatTime(selectedEvent?.end) : ''"></span>
            </div>
          </div>
          <button @click="selectedEvent = null"
                  class="flex-shrink-0 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition text-slate-400 hover:text-slate-600">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
          </button>
        </div>

        {{-- Status Pills --}}
        <div class="flex flex-wrap gap-2 mb-5">
          <span class="status-pill"
                :class="selectedEvent?.extendedProps?.isCompleted
                  ? 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200'
                  : (selectedEvent?.extendedProps?.isCancelled
                    ? 'bg-gray-100 text-gray-500 ring-1 ring-gray-200'
                    : 'bg-indigo-100 text-indigo-700 ring-1 ring-indigo-200')"
                x-text="selectedEvent?.extendedProps?.isCompleted
                  ? '✅ Selesai'
                  : (selectedEvent?.extendedProps?.isCancelled
                    ? '❌ Dibatalkan'
                    : '📅 Terjadwal')"></span>

          <span class="status-pill"
                :class="selectedEvent?.extendedProps?.type === 'online'
                  ? 'bg-cyan-100 text-cyan-700 ring-1 ring-cyan-200'
                  : 'bg-orange-100 text-orange-700 ring-1 ring-orange-200'">
            <span x-text="selectedEvent?.extendedProps?.type === 'online' ? '💻' : '📍'"></span>
            <span x-text="selectedEvent?.extendedProps?.type === 'online' ? 'Online' : 'Offline'"></span>
          </span>

          <span x-show="selectedEvent?.extendedProps?.hasInvoice" class="status-pill"
                :class="selectedEvent?.extendedProps?.isPaid
                  ? 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200'
                  : 'bg-rose-100 text-rose-700 ring-1 ring-rose-200'">
            <span x-text="selectedEvent?.extendedProps?.isPaid ? '💰' : '⚠️'"></span>
            <span x-text="selectedEvent?.extendedProps?.isPaid ? 'Lunas' : 'Belum Bayar'"></span>
          </span>
        </div>

        {{-- Detail Cards --}}
        <div class="space-y-2.5">
          <div class="flex items-center justify-between p-3.5 rounded-xl bg-gradient-to-r from-slate-50 to-slate-100 hover:from-slate-100 hover:to-slate-200 transition">
            <span class="text-sm text-slate-500 font-medium">👨‍🏫 Guru</span>
            <span class="text-sm font-bold text-slate-800" x-text="selectedEvent?.extendedProps?.teacherName || '—'"></span>
          </div>

          <div class="flex items-center justify-between p-3.5 rounded-xl bg-gradient-to-r from-slate-50 to-slate-100 hover:from-slate-100 hover:to-slate-200 transition">
            <span class="text-sm text-slate-500 font-medium">⏱️ Durasi</span>
            <span class="text-sm font-bold text-slate-800" x-text="(selectedEvent?.extendedProps?.duration || 0) + ' jam'"></span>
          </div>

          <div x-show="selectedEvent?.extendedProps?.location" class="flex items-center justify-between p-3.5 rounded-xl bg-gradient-to-r from-slate-50 to-slate-100 hover:from-slate-100 hover:to-slate-200 transition">
            <span class="text-sm text-slate-500 font-medium">📍 Lokasi</span>
            <span class="text-sm font-bold text-slate-800" x-text="selectedEvent?.extendedProps?.location"></span>
          </div>

          <div x-show="selectedEvent?.extendedProps?.hourlyRate > 0" class="flex items-center justify-between p-3.5 rounded-xl bg-gradient-to-r from-indigo-50 to-purple-50 hover:from-indigo-100 hover:to-purple-100 transition">
            <span class="text-sm text-indigo-600 font-medium">💵 Tarif / Jam</span>
            <span class="text-sm font-bold text-indigo-700" x-text="'Rp ' + formatNumber(selectedEvent?.extendedProps?.hourlyRate)"></span>
          </div>

          <div x-show="selectedEvent?.extendedProps?.totalFee > 0" class="flex items-center justify-between p-3.5 rounded-xl bg-gradient-to-r from-emerald-50 to-teal-50 hover:from-emerald-100 hover:to-teal-100 transition">
            <span class="text-sm text-emerald-600 font-medium">🧾 Total Biaya</span>
            <span class="text-sm font-extrabold text-emerald-700" x-text="'Rp ' + formatNumber(selectedEvent?.extendedProps?.totalFee)"></span>
          </div>

          <div x-show="selectedEvent?.extendedProps?.invoiceNumber" class="flex items-center justify-between p-3.5 rounded-xl bg-gradient-to-r from-violet-50 to-fuchsia-50 hover:from-violet-100 hover:to-fuchsia-100 transition">
            <span class="text-sm text-violet-600 font-medium">🧾 Invoice</span>
            <span class="text-sm font-bold text-violet-700" x-text="'#' + selectedEvent?.extendedProps?.invoiceNumber"></span>
          </div>

          <div x-show="selectedEvent?.extendedProps?.sessionReport" class="p-3.5 rounded-xl bg-gradient-to-r from-amber-50 to-yellow-50 border border-amber-200">
            <div class="flex items-center gap-1.5 mb-1.5">
              <svg class="w-4 h-4 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
              <span class="text-xs font-extrabold text-amber-700">📝 Laporan Sesi</span>
            </div>
            <p class="text-sm text-amber-800 leading-relaxed" x-text="selectedEvent?.extendedProps?.sessionReport"></p>
          </div>
        </div>

        {{-- Action Button --}}
        <div class="mt-6">
          <button @click="selectedEvent = null"
                  class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-bold bg-gradient-to-r from-slate-100 to-slate-200 hover:from-slate-200 hover:to-slate-300 text-slate-700 transition shadow-sm">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script>
function statsData() {
  return {
    stats: { total: 0, completed: 0, upcoming: 0, thisMonth: 0 },
    async fetchStats() {
      try {
        const res = await fetch('{{ route('student.schedules.calendar') }}?stats=1', {
          headers: { 'Accept': 'application/json' }
        });
        if (res.ok) {
          const data = await res.json();
          if (data.stats) this.stats = data.stats;
        }
      } catch (e) {
        // silent fail — stats are non-critical
      }
    }
  };
}

function studentCalendar() {
  return {
    calendar: null,
    selectedEvent: null,

    init() {
      const calendarEl = document.getElementById('calendar');
      const dataUrl = '{{ route('student.schedules.calendar') }}';

      this.calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
        },
        buttonText: {
          today: 'Hari Ini',
          month: 'Bulan',
          week: 'Minggu',
          day: 'Hari',
          list: 'Agenda'
        },
        locale: 'id',
        timeZone: 'local',
        firstDay: 1,
        eventTimeFormat: {
          hour: '2-digit',
          minute: '2-digit',
          hour12: false
        },
        events: function(info, successCallback, failureCallback) {
          const start = info.startStr.split('T')[0];
          const end = info.endStr.split('T')[0];

          fetch(dataUrl + '?start=' + start + '&end=' + end, {
            headers: { 'Accept': 'application/json' }
          })
          .then(response => response.json())
          .then(data => {
            const events = data.events || data;
            events.forEach(event => {
              event.className = [];
              const p = event.extendedProps || {};

              if (p.isCancelled) {
                event.className.push('event-cancelled');
              } else if (p.isCompleted) {
                if (p.isPaid) {
                  event.className.push('event-completed-paid');
                } else {
                  event.className.push('event-completed-unpaid');
                }
              } else if (p.type === 'online') {
                event.className.push('event-online');
              } else {
                event.className.push('event-offline');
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
        height: 'auto',
        eventDidMount: function(info) {
          // Add tooltip
          const props = info.event.extendedProps;
          if (props) {
            let tip = info.event.title;
            if (props.teacherName) tip += '\n👨‍🏫 ' + props.teacherName;
            if (props.type) tip += '\n' + (props.type === 'online' ? '💻 Online' : '📍 Offline');
            info.el.setAttribute('title', tip);
          }
        }
      });

      this.calendar.render();
    },

    formatDateTime(dateStr) {
      if (!dateStr) return '';
      const date = new Date(dateStr);
      return date.toLocaleDateString('id-ID', {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
        hour: '2-digit', minute: '2-digit'
      });
    },

    formatTime(dateStr) {
      if (!dateStr) return '';
      return new Date(dateStr).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    },

    formatNumber(num) {
      if (!num) return '0';
      return new Intl.NumberFormat('id-ID').format(num);
    },

    modalAccentClass() {
      const p = this.selectedEvent?.extendedProps;
      if (!p) return 'from-indigo-500 to-purple-500';
      if (p.isCancelled) return 'from-gray-400 to-gray-500';
      if (p.isCompleted && p.isPaid) return 'from-emerald-500 to-teal-500';
      if (p.isCompleted && !p.isPaid) return 'from-rose-500 to-pink-500';
      if (p.type === 'online') return 'from-cyan-500 to-blue-500';
      return 'from-orange-500 to-amber-500';
    }
  };
}
</script>
@endpush

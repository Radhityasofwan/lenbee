// resources/js/app.js
import Alpine from 'alpinejs'
import collapse from '@alpinejs/collapse'
import persist from '@alpinejs/persist'
import focus from '@alpinejs/focus'
import axios from 'axios'

// ===== Early dark-mode apply (minimize FOUC) ================================
(() => {
  try {
    const key = 'ayri-theme-mode'
    const saved = localStorage.getItem(key)
    const systemDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches
    const mode = saved ? JSON.parse(saved) : 'light'
    const isDark = mode === 'system' ? systemDark : mode === 'dark'
    document.documentElement.classList.toggle('dark', !!isDark)
  } catch { /* no-op */ }
})()
// ===========================================================================

// Register Alpine plugins
Alpine.plugin(collapse)
Alpine.plugin(persist)
Alpine.plugin(focus) // x-trap tersedia dari plugin focus

window.Alpine = Alpine

// Axios + CSRF
const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (token) axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios = axios;

// ✅ Theme store (persist)
Alpine.store('theme', {
  // simpan di key yang stabil agar sinkron dengan IIFE
  mode: Alpine.$persist('light').as('ayri-theme-mode'), // 'light' | 'dark' | 'system'
  get isDark() {
    if (this.mode === 'system') {
      return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches
    }
    return this.mode === 'dark'
  },
  set(mode) {
    this.mode = mode
    this.apply()
  },
  apply() {
    document.documentElement.classList.toggle('dark', this.isDark)
  },
})

// Re-apply on system scheme change (dengan fallback Safari lama)
try {
  const mq = window.matchMedia?.('(prefers-color-scheme: dark)')
  if (mq) {
    if (mq.addEventListener) {
      mq.addEventListener('change', () => Alpine.store('theme').apply())
    } else if (mq.addListener) {
      mq.addListener(() => Alpine.store('theme').apply())
    }
  }
} catch { /* no-op */ }

// ✅ Sidebar store (hover-aware, non-persist)
Alpine.store('sidebar', {
  expanded: false,
  set(v) { this.expanded = !!v },
})

// ✅ Global Toast store (sinkron dengan Ayri UI)
Alpine.store('toast', {
  open: false,
  text: '',
  type: 'info', // 'info' | 'success' | 'warning' | 'error'
  _timer: null,
  show(text, type = 'info', duration = 4500) {
    this.text = String(text ?? '')
    this.type = type
    this.open = true
    clearTimeout(this._timer)
    this._timer = setTimeout(() => { this.open = false }, duration)
  },
  close() {
    this.open = false
    clearTimeout(this._timer)
  }
})

// Opsional: trigger dari mana saja
window.addEventListener('toast', (e) => {
  const { text, type, duration } = e.detail || {}
  Alpine.store('toast').show(text, type, duration)
})

// Tutup menu mobile saat ESC (aman, opsional)
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') {
    const root = document.querySelector('[x-data]')
    if (root && root.__x) {
      try {
        if (typeof root.__x.$data?.mobileOpen !== 'undefined') {
          root.__x.$data.mobileOpen = false
        }
      } catch { /* no-op */ }
    }
  }
})

// ===================== DATETIME PICKER (24-JAM) =============================
// Menggunakan Flatpickr agar tampil 24-jam (00:00–23:59), tanpa AM/PM.
import flatpickr from 'flatpickr'
import 'flatpickr/dist/flatpickr.css'
import { Indonesian } from 'flatpickr/dist/l10n/id'

function initDatetimePicker24(selector) {
  const nodes = Array.from(document.querySelectorAll(selector))
  if (!nodes.length) return

  nodes.forEach((el) => {
    let defaultDate = undefined
    const raw = el.value || el.getAttribute('value')
    if (raw) {
      defaultDate = raw.replace('T', ' ')
    }

    flatpickr(el, {
      enableTime: true,
      time_24hr: true,
      dateFormat: 'Y-m-d H:i',
      altInput: true,
      altFormat: 'd M Y H:i',
      minuteIncrement: 1,
      locale: Indonesian,
      defaultDate,
      allowInput: true,
    })
  })
}

document.addEventListener('DOMContentLoaded', () => {
  initDatetimePicker24('#start_time, #end_time, input.datetime-picker')
})

// ===========================================================================

// Start Alpine & sync theme
Alpine.start()
Alpine.store('theme').apply()

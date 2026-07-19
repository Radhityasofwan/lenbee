// resources/js/app.js
import '@hotwired/turbo'
import Alpine from 'alpinejs'
import collapse from '@alpinejs/collapse'
import persist from '@alpinejs/persist'
import focus from '@alpinejs/focus'
import axios from 'axios'

// ===== Early dark-mode apply (minimize FOUC) ================================
const initialThemeMode = (() => {
  try {
    const key = 'ayri-theme-mode'
    const saved = localStorage.getItem(key)
    if (saved) {
      const parsed = JSON.parse(saved)
      if (parsed === 'dark' || parsed === 'light' || parsed === 'system') return parsed
    }

    // Legacy fallback (old key: "theme" => { dark: true/false })
    const legacy = localStorage.getItem('theme')
    if (legacy) {
      const legacyObj = JSON.parse(legacy)
      if (legacyObj && typeof legacyObj.dark === 'boolean') {
        const mode = legacyObj.dark ? 'dark' : 'light'
        try { localStorage.setItem(key, JSON.stringify(mode)) } catch { /* no-op */ }
        return mode
      }
    }
  } catch { /* no-op */ }

  return 'light'
})();

;(() => {
  try {
    const systemDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches
    const isDark = initialThemeMode === 'system' ? systemDark : initialThemeMode === 'dark'
    document.documentElement.classList.toggle('dark', !!isDark)
  } catch { /* no-op */ }
})();
// ===========================================================================

// Register Alpine plugins
Alpine.plugin(collapse)
Alpine.plugin(persist)
Alpine.plugin(focus) // x-trap tersedia dari plugin focus

window.Alpine = Alpine

// ==== Turbo helpers ========================================================
// soft visit/refresh (no full reload) + fallback
let __navLock = false
const lockNav = () => {
  __navLock = true
  setTimeout(() => { __navLock = false }, 1200)
}
window.softVisit = (url, opts = {}) => {
  if (__navLock) return
  try {
    if (window.Turbo?.visit) {
      lockNav()
      window.Turbo.visit(url, { action: opts.action || 'advance' })
      return
    }
  } catch { /* no-op */ }
  lockNav()
  window.location.href = url
}
window.softRefresh = (url = window.location.href) => {
  if (__navLock) return
  try {
    if (window.Turbo?.visit) {
      lockNav()
      window.Turbo.visit(url, { action: 'replace' })
      return
    }
  } catch { /* no-op */ }
  lockNav()
  window.location.reload()
}
// ==========================================================================

// Axios + CSRF
const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (token) axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios = axios;

// ✅ Theme store (persist)
Alpine.store('theme', {
  // simpan di key yang stabil agar sinkron dengan IIFE
  mode: Alpine.$persist(initialThemeMode).as('ayri-theme-mode'), // 'light' | 'dark' | 'system'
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
  toggle() {
    this.set(this.isDark ? 'light' : 'dark')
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

// ✅ Sidebar store (hover-aware + pinned)
Alpine.store('sidebar', {
  pinned: Alpine.$persist(false).as('sidebar-pinned'),
  expanded: false,
  _hoverTimer: null,
  init() {
    this.expanded = !!this.pinned
  },
  set(v) {
    if (this.pinned) {
      this.expanded = true
      return
    }
    clearTimeout(this._hoverTimer)
    if (v) {
      this.expanded = true
    } else {
      // kecilkan dengan delay untuk menghindari flicker/loop saat hover
      this._hoverTimer = setTimeout(() => {
        if (!this.pinned) this.expanded = false
      }, 140)
    }
  },
  togglePinned() {
    this.pinned = !this.pinned
    clearTimeout(this._hoverTimer)
    this.expanded = this.pinned ? true : false
  },
  collapse() {
    this.pinned = false
    clearTimeout(this._hoverTimer)
    this.expanded = false
  },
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
    if (el._flatpickr) return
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

function bootUI() {
  initDatetimePicker24('#start_time, #end_time, input.datetime-picker')
  try { Alpine.store('theme')?.apply() } catch { /* no-op */ }
}

document.addEventListener('turbo:load', () => {
  try { Alpine.initTree(document.body) } catch { /* no-op */ }
  bootUI()
})

document.addEventListener('turbo:before-cache', () => {
  try { Alpine.destroyTree(document.body) } catch { /* no-op */ }
  document.querySelectorAll('.flatpickr-calendar').forEach((el) => el.remove())
})

// Fallback untuk non-Turbo (atau jika Turbo dimatikan)
if (!window.Turbo) {
  document.addEventListener('DOMContentLoaded', () => {
    bootUI()
  })
}

// ===== Turbo loading UX (anti-nyangkut) ====================================
const loaderEl = () => document.getElementById('global-loader')
let loaderTimer = null

function showLoader() {
  const el = loaderEl()
  if (!el) return
  el.classList.remove('opacity-0', 'pointer-events-none')
  el.classList.add('opacity-100')
  el.setAttribute('aria-hidden', 'false')
  clearTimeout(loaderTimer)
  loaderTimer = setTimeout(hideLoader, 15000) // fail-safe
}

function hideLoader() {
  const el = loaderEl()
  if (!el) return
  el.classList.add('opacity-0', 'pointer-events-none')
  el.classList.remove('opacity-100')
  el.setAttribute('aria-hidden', 'true')
  clearTimeout(loaderTimer)
}

try { window.Turbo?.setProgressBarDelay?.(150) } catch { /* no-op */ }

document.addEventListener('turbo:before-visit', showLoader)
document.addEventListener('turbo:visit', showLoader)
document.addEventListener('turbo:submit-start', showLoader)
document.addEventListener('turbo:load', hideLoader)
document.addEventListener('turbo:render', hideLoader)
document.addEventListener('turbo:submit-end', hideLoader)
document.addEventListener('turbo:fetch-request-error', hideLoader)
document.addEventListener('turbo:fetch-response-error', hideLoader)
document.addEventListener('turbo:before-cache', () => {
  hideLoader()
  // Bersihkan state UI yang sering "menempel" dan membuat halaman terasa stuck
  document.documentElement.classList.remove('overflow-hidden')
  document.body?.classList.remove('overflow-hidden')
  document.querySelectorAll('.modal-backdrop,.dropdown-layer').forEach((el) => el.remove())
})
// ===========================================================================

// Global page-load hook (Turbo-aware) untuk inline script di blade
document.addEventListener('turbo:load', () => {
  document.dispatchEvent(new CustomEvent('app:page-load'))
})
if (!window.Turbo) {
  document.addEventListener('DOMContentLoaded', () => {
    document.dispatchEvent(new CustomEvent('app:page-load'))
  })
}

// ===========================================================================

// Start Alpine & sync theme
Alpine.start()
Alpine.store('theme').apply()

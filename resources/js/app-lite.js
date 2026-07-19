/* ============================================================
   LENBEE APP-LITE — Vanilla JS (~3KB)
   Replaces: Alpine.js + Turbo + Axios + Flatpickr (148KB)
   Provides: sidebar, theme, toast, mobile menu, CSRF
   Target: <1s load, zero framework dependency
   ============================================================ */

// ---------- THEME (dark/light) ----------
;(function(){
  var KEY = 'lenbee-theme';
  var saved = localStorage.getItem(KEY);
  var isDark = saved === 'dark';
  if (!saved) {
    isDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
  }
  document.documentElement.classList.toggle('dark', isDark);

  window.Lenbee = window.Lenbee || {};
  window.Lenbee.theme = {
    isDark: isDark,
    toggle: function(){
      this.isDark = !this.isDark;
      document.documentElement.classList.toggle('dark', this.isDark);
      localStorage.setItem(KEY, this.isDark ? 'dark' : 'light');
    }
  };

  // Listen for system changes
  try {
    var mq = window.matchMedia('(prefers-color-scheme: dark)');
    if (mq.addEventListener) {
      mq.addEventListener('change', function(e){
        if (!localStorage.getItem(KEY)) {
          document.documentElement.classList.toggle('dark', e.matches);
          window.Lenbee.theme.isDark = e.matches;
        }
      });
    }
  } catch(e) { /* no-op */ }
})();

// ---------- SIDEBAR — instant hover, smooth pin only ----------
;(function(){
  var KEY = 'lenbee-sidebar-pinned';
  var pinned = localStorage.getItem(KEY) === 'true';
  var timer = null;
  var sidebar = null;
  var root = document.documentElement;

  function getSb(){
    if (!sidebar) sidebar = document.querySelector('[data-sidebar]');
    return sidebar;
  }

  // Hover: INSTANT snap (no transition) — links always responsive
  function expandInstant(v) {
    var el = getSb();
    if (!el) return;
    el.classList.remove('sb-animate'); // ensure no transition during hover
    el.classList.toggle('sidebar-expanded', v);
    root.style.setProperty('--sidebar-w', v ? '16rem' : '4.5rem');
  }

  // Pin toggle: SMOOTH transition (deliberate user action)
  function expandAnimated(v) {
    var el = getSb();
    if (!el) return;
    el.classList.add('sb-animate');
    el.classList.toggle('sidebar-expanded', v);
    root.style.setProperty('--sidebar-w', v ? '16rem' : '4.5rem');
    // Remove transition class after animation completes
    clearTimeout(timer);
    timer = setTimeout(function(){ el.classList.remove('sb-animate'); }, 200);
  }

  window.Lenbee.sidebar = {
    get pinned() { return pinned; },
    init: function() {
      var el = getSb();
      if (!el) return;
      // Hover: instant expand, delayed collapse
      el.addEventListener('mouseenter', function(){
        if (!pinned) { clearTimeout(timer); expandInstant(true); }
      });
      el.addEventListener('mouseleave', function(){
        if (!pinned) {
          timer = setTimeout(function(){ expandInstant(false); }, 200);
        }
      });
    },
    togglePinned: function(){
      pinned = !pinned;
      localStorage.setItem(KEY, pinned);
      clearTimeout(timer);
      expandAnimated(pinned);
    }
  };

  document.addEventListener('DOMContentLoaded', function(){
    window.Lenbee.sidebar.init();
  });
})();

// ---------- MOBILE MENU ----------
;(function(){
  document.addEventListener('click', function(e){
    var btn = e.target.closest('[data-mobile-toggle]');
    if (btn) {
      var sidebar = document.querySelector('[data-sidebar]');
      var overlay = document.querySelector('[data-mobile-overlay]');
      if (sidebar) sidebar.classList.toggle('-translate-x-full');
      if (overlay) overlay.classList.toggle('hidden');
      document.body.classList.toggle('overflow-hidden');
    }
    var overlay = e.target.closest('[data-mobile-overlay]');
    if (overlay) {
      var sidebar = document.querySelector('[data-sidebar]');
      if (sidebar) sidebar.classList.add('-translate-x-full');
      overlay.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }
  });
})();

// ---------- TOAST ----------
;(function(){
  var container = null;
  var timer = null;

  function getContainer(){
    if (!container) {
      container = document.createElement('div');
      container.className = 'fixed top-4 right-4 z-[100] flex flex-col gap-2 max-w-sm';
      container.setAttribute('aria-live', 'polite');
      document.body.appendChild(container);
    }
    return container;
  }

  window.Lenbee.toast = {
    show: function(text, type, duration){
      type = type || 'info';
      duration = duration || 4000;
      var parent = getContainer();
      var colors = {
        success: 'bg-emerald-500',
        error: 'bg-rose-500',
        warning: 'bg-amber-500',
        info: 'bg-sky-500'
      };
      var el = document.createElement('div');
      el.className = (colors[type] || colors.info) + ' text-white px-4 py-3 rounded-xl shadow-lg text-sm font-medium flex items-center gap-2 animate-toast-in';
      el.style.cssText = 'animation: toastIn .3s ease';
      el.textContent = text;
      parent.appendChild(el);

      clearTimeout(timer);
      timer = setTimeout(function(){
        el.style.opacity = '0';
        el.style.transition = 'opacity .3s';
        setTimeout(function(){ if(el.parentNode) el.parentNode.removeChild(el); }, 300);
      }, duration);
    }
  };

  // Inject toast animation
  var style = document.createElement('style');
  style.textContent = '@keyframes toastIn { from { opacity:0; transform:translateX(50px) } to { opacity:1; transform:translateX(0) } }';
  document.head.appendChild(style);
})();

// ---------- CSRF (Axios replacement for fetch) ----------
;(function(){
  var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
  if (token) {
    // Patch native fetch to include CSRF
    var origFetch = window.fetch;
    window.fetch = function(url, opts){
      opts = opts || {};
      opts.headers = opts.headers || {};
      if (!(opts.headers instanceof Headers)) {
        opts.headers = new Headers(opts.headers);
      }
      if (!opts.headers.has('X-CSRF-TOKEN') && !opts.headers.has('x-csrf-token')) {
        opts.headers.set('X-CSRF-TOKEN', token);
      }
      if (!opts.headers.has('X-Requested-With')) {
        opts.headers.set('X-Requested-With', 'XMLHttpRequest');
      }
      return origFetch.call(this, url, opts);
    };
  }
})();

// ---------- SMOOTH PAGE NAVIGATION ----------
;(function(){
  window.Lenbee.navigate = function(url){
    // Simple navigation with loading state
    var loader = document.getElementById('global-loader');
    if (loader) {
      loader.classList.add('opacity-100');
      loader.classList.remove('opacity-0', 'pointer-events-none');
    }
    window.location.href = url;
  };
})();

console.log('🐝 Lenbee Lite ready — %sKB', (new Blob([document.querySelector('script[src*="app-lite"]')?.textContent || '']).size / 1024).toFixed(1) || '~3');

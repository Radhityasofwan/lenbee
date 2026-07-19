{{-- Student Styles — Refined, Responsive, Minimal --}}
<style>
  /* ═══════════════════════════════════════
     SIDEBAR — Precise, hidden scrollbar, smooth
     ═══════════════════════════════════════ */
  @media(min-width:1024px){
    [data-sidebar] {
      width: 5.5rem; min-width: 5.5rem;
      scrollbar-width: none;           /* Firefox */
      -ms-overflow-style: none;        /* IE/Edge */
    }
    [data-sidebar]::-webkit-scrollbar { display: none; }  /* Chrome/Safari */
    [data-sidebar].sidebar-expanded { width: 18rem; min-width: 18rem; }
  }

  /* Mobile: sidebar slides in from left, no scrollbar */
  @media(max-width:1023px){
    [data-sidebar] {
      scrollbar-width: none;
      -ms-overflow-style: none;
    }
    [data-sidebar]::-webkit-scrollbar { display: none; }
  }

  /* Sidebar nav items — precise spacing */
  [data-sidebar] nav a,
  [data-sidebar] nav button {
    transition: all .18s ease;
  }

  /* ═══════════════════════════════════════
     CARDS — Elegant, minimal border
     ═══════════════════════════════════════ */
  .student-card {
    background: #fff;
    border-radius: 22px;
    border: 1.5px solid #f0ece6;
    box-shadow: 0 2px 12px rgba(0,0,0,.025);
    padding: 22px;
    transition: all .25s ease;
  }
  .student-card:hover {
    border-color: #e2ddd6;
    box-shadow: 0 6px 24px rgba(0,0,0,.045);
    transform: translateY(-2px);
  }

  .student-card-coral { background: linear-gradient(135deg,#fff,#fff5f5); border-color:#ffe8e8; }
  .student-card-sky   { background: linear-gradient(135deg,#fff,#f5fdfc); border-color:#ddf5f2; }
  .student-card-mint  { background: linear-gradient(135deg,#fff,#f8fdf9); border-color:#d8f0e4; }
  .student-card-sun   { background: linear-gradient(135deg,#fff,#fffef8); border-color:#fef9e0; }
  .student-card-lav   { background: linear-gradient(135deg,#fff,#faf8fc); border-color:#efe8f4; }

  /* ═══════════════════════════════════════
     LIST ITEMS
     ═══════════════════════════════════════ */
  .student-item {
    display: flex; align-items: center; gap: 14px;
    padding: 14px 16px; border-radius: 16px;
    border: 1.5px solid transparent;
    transition: all .2s ease;
  }
  .student-item:hover {
    background: #fafaf9; border-color: #f0ece6;
  }

  /* ═══════════════════════════════════════
     BUTTONS
     ═══════════════════════════════════════ */
  .student-btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 11px 22px; border-radius: 50px;
    font-weight: 700; font-size: .88rem;
    transition: all .2s ease; cursor: pointer;
    border: none; text-decoration: none;
  }
  .student-btn-primary {
    background: linear-gradient(135deg, #FF6B6B, #FF85A2);
    color: #fff;
    box-shadow: 0 3px 14px rgba(255,107,107,.2);
  }
  .student-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 5px 20px rgba(255,107,107,.28); }
  .student-btn-outline { background: #fff; color: #374151; border: 1.5px solid #e5e7eb; }
  .student-btn-outline:hover { border-color: #FF6B6B; color: #FF6B6B; }

  /* ═══════════════════════════════════════
     BADGES
     ═══════════════════════════════════════ */
  .student-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 4px 12px; border-radius: 50px;
    font-size: .73rem; font-weight: 700; letter-spacing: .2px;
  }
  .student-badge-coral { background:#FFE8E8; color:#c0392b; }
  .student-badge-sky   { background:#DCF8F6; color:#0d7377; }
  .student-badge-mint  { background:#E6F6EE; color:#1e6f5c; }
  .student-badge-sun   { background:#FFF9E0; color:#b8860b; }
  .student-badge-lav   { background:#F2EDF7; color:#5b3d7a; }
  .student-badge-amber { background:#FFF3E0; color:#c06014; }

  /* ═══════════════════════════════════════
     PROGRESS BAR
     ═══════════════════════════════════════ */
  .student-progress-track {
    width: 100%; height: 8px; background: #f1f5f9;
    border-radius: 20px; overflow: hidden;
  }
  .student-progress-fill {
    height: 100%; border-radius: 20px;
    background: linear-gradient(90deg, #FF6B6B, #FFB347, #4ECDC4);
    transition: width .8s cubic-bezier(.4,0,.2,1);
  }

  /* ═══════════════════════════════════════
     EMPTY STATE
     ═══════════════════════════════════════ */
  .student-empty {
    text-align: center; padding: 48px 24px;
  }
  .student-empty-icon { font-size: 2.5rem; margin-bottom: 12px; opacity: .35; }
  .student-empty h3 { font-size: 1.1rem; font-weight: 700; color: #64748b; margin-bottom: 4px; }
  .student-empty p { font-size: .85rem; color: #94a3b8; font-weight: 500; }

  /* ═══════════════════════════════════════
     HEADINGS
     ═══════════════════════════════════════ */
  .student-heading {
    display: flex; align-items: center; gap: 10px;
    font-size: 1.2rem; font-weight: 800; color: #1e293b;
    letter-spacing: -.3px;
  }

  /* ═══════════════════════════════════════
     RESPONSIVE
     ═══════════════════════════════════════ */
  @media(max-width:639px){
    main { padding: 16px !important; }
  }
</style>

{{-- Student Styles — Warm wood tones, refined, responsive --}}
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
     CARDS — Warm wood border, elegant shadow
     ═══════════════════════════════════════ */
  .student-card {
    background: #FEFCFA;
    border-radius: 22px;
    border: 1.5px solid var(--wood-border);
    box-shadow: 0 2px 12px rgba(0,0,0,.025);
    padding: 22px;
    transition: all .25s ease;
  }
  .student-card:hover {
    border-color: var(--wood-dark);
    box-shadow: 0 6px 24px rgba(139,115,85,.08);
    transform: translateY(-2px);
  }

  .student-card-coral { background: linear-gradient(135deg,#FEFCFA,#F8F3EC); border-color:#F0EAE0; }
  .student-card-sky   { background: linear-gradient(135deg,#FEFCFA,#F0F5F0); border-color:#E6EDE6; }
  .student-card-mint  { background: linear-gradient(135deg,#FEFCFA,#ECF3EC); border-color:#DCE8DC; }
  .student-card-sun   { background: linear-gradient(135deg,#FEFCFA,#F5EEE5); border-color:#EDE2D5; }
  .student-card-lav   { background: linear-gradient(135deg,#FEFCFA,#F5F0EA); border-color:#EDE4D8; }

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
    background: #F7F2EC; border-color: var(--wood-border);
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
    background: linear-gradient(135deg, var(--coral), var(--orange));
    color: #fff;
    box-shadow: 0 3px 14px rgba(196,168,130,.25);
  }
  .student-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 5px 20px rgba(196,168,130,.35); }
  .student-btn-outline { background: #FEFCFA; color: #374151; border: 1.5px solid #e5e7eb; }
  .student-btn-outline:hover { border-color: var(--coral); color: var(--coral); }

  /* ═══════════════════════════════════════
     BADGES
     ═══════════════════════════════════════ */
  .student-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 4px 12px; border-radius: 50px;
    font-size: .73rem; font-weight: 700; letter-spacing: .2px;
  }
  .student-badge-coral { background:var(--coral-bg); color:#8B7355; }
  .student-badge-sky   { background:var(--sky-bg); color:#5C7A5C; }
  .student-badge-mint  { background:var(--mint-bg); color:#5C8C5C; }
  .student-badge-sun   { background:var(--sun-bg); color:#8B7A5C; }
  .student-badge-lav   { background:var(--lavender-bg); color:#7A6B5C; }
  .student-badge-amber { background:var(--peach-bg); color:#8B6B4A; }

  /* ═══════════════════════════════════════
     PROGRESS BAR
     ═══════════════════════════════════════ */
  .student-progress-track {
    width: 100%; height: 8px; background: #EDE6DC;
    border-radius: 20px; overflow: hidden;
  }
  .student-progress-fill {
    height: 100%; border-radius: 20px;
    background: linear-gradient(90deg, var(--coral), var(--orange), var(--amber));
    transition: width .8s cubic-bezier(.4,0,.2,1);
  }

  /* ═══════════════════════════════════════
     EMPTY STATE
     ═══════════════════════════════════════ */
  .student-empty {
    text-align: center; padding: 48px 24px;
  }
  .student-empty-icon { font-size: 2.5rem; margin-bottom: 12px; opacity: .35; }
  .student-empty h3 { font-size: 1.1rem; font-weight: 700; color: #8B7355; margin-bottom: 4px; }
  .student-empty p { font-size: .85rem; color: #B8A58A; font-weight: 500; }

  /* ═══════════════════════════════════════
     HEADINGS
     ═══════════════════════════════════════ */
  .student-heading {
    display: flex; align-items: center; gap: 10px;
    font-size: 1.2rem; font-weight: 800; color: var(--wood-text);
    letter-spacing: -.3px;
  }

  /* ═══════════════════════════════════════
     RESPONSIVE
     ═══════════════════════════════════════ */
  @media(max-width:639px){
    main { padding: 16px !important; }
  }
</style>

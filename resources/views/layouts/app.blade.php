<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title','TaskMaster') — Manajemen Tugas</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />

  <style>
    /* ════════════════════════════════════════════════════
       DESIGN TOKENS
    ════════════════════════════════════════════════════ */
    :root {
      /* Cream palette */
      --cr-0  : #FFFDF8;
      --cr-1  : #FBF6EC;
      --cr-2  : #F3E9D2;
      --cr-3  : #E6D4B0;
      --cr-4  : #C9AF83;

      /* Blue palette */
      --bl-0  : #F0F5FF;
      --bl-1  : #DBEAFE;
      --bl-2  : #93C5FD;
      --bl-3  : #3B82F6;
      --bl-4  : #1D4ED8;
      --bl-5  : #1E3A8A;
      --bl-6  : #172554;

      /* Text */
      --tx-dark  : #111827;
      --tx-mid   : #374151;
      --tx-soft  : #6B7280;
      --tx-ghost : #9CA3AF;

      /* Shadows */
      --sh-xs : 0 1px 2px rgba(17,24,39,.05);
      --sh-sm : 0 2px 8px rgba(17,24,39,.08), 0 1px 3px rgba(17,24,39,.04);
      --sh-md : 0 8px 24px rgba(29,78,216,.10), 0 2px 8px rgba(17,24,39,.06);
      --sh-lg : 0 20px 48px rgba(29,78,216,.14), 0 6px 18px rgba(17,24,39,.08);

      /* Radii */
      --r-sm : 10px;
      --r-md : 16px;
      --r-lg : 24px;
    }

    /* ════════════════════════════════════════════════════
       RESET + BASE
    ════════════════════════════════════════════════════ */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 14px;
      color: var(--tx-dark);
      background: var(--cr-0);
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* Ambient background */
    body::before {
      content: '';
      position: fixed; inset: 0; z-index: 0;
      background:
        radial-gradient(ellipse 70% 55% at 0% 0%,   rgba(147,197,253,.22) 0%, transparent 65%),
        radial-gradient(ellipse 50% 45% at 100% 100%, rgba(230,212,176,.35) 0%, transparent 60%),
        radial-gradient(ellipse 40% 35% at 60% 40%,  rgba(240,245,255,.40) 0%, transparent 70%);
      pointer-events: none;
    }

    a { text-decoration: none; color: inherit; }
    ul { list-style: none; }

    /* ════════════════════════════════════════════════════
       SIDEBAR
    ════════════════════════════════════════════════════ */
    .sidebar {
      position: fixed; left: 0; top: 0; bottom: 0;
      width: 256px;
      background: linear-gradient(168deg, var(--bl-6) 0%, var(--bl-5) 45%, #1a3f7a 100%);
      display: flex; flex-direction: column;
      z-index: 200;
      /* fine diagonal pattern */
      background-image:
        linear-gradient(168deg, var(--bl-6) 0%, var(--bl-5) 45%, #1a3f7a 100%),
        repeating-linear-gradient(
          45deg,
          rgba(255,255,255,.012) 0px,
          rgba(255,255,255,.012) 1px,
          transparent 1px,
          transparent 12px
        );
    }

    /* glow top-left */
    .sidebar::before {
      content: '';
      position: absolute; top: -40px; left: -40px;
      width: 200px; height: 200px;
      background: radial-gradient(circle, rgba(59,130,246,.35), transparent 70%);
      pointer-events: none;
    }

    .sb-brand {
      padding: 28px 24px 22px;
      border-bottom: 1px solid rgba(255,255,255,.10);
      position: relative; z-index: 1;
    }

    .sb-brand-logo {
      display: flex; align-items: center; gap: 10px;
      margin-bottom: 4px;
    }

    .sb-brand-icon {
      width: 36px; height: 36px;
      background: linear-gradient(135deg, var(--bl-3), var(--bl-2));
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 16px; color: #fff;
      box-shadow: 0 4px 14px rgba(59,130,246,.45);
    }

    .sb-brand-name {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.55rem; font-weight: 700;
      color: #fff; letter-spacing: -.4px;
    }

    .sb-brand-sub {
      font-size: .68rem; color: rgba(255,255,255,.45);
      letter-spacing: 1.2px; text-transform: uppercase;
      padding-left: 46px;
    }

    .sb-nav {
      flex: 1;
      padding: 18px 14px;
      overflow-y: auto;
    }

    .sb-section {
      font-size: .62rem; font-weight: 700;
      letter-spacing: 1.5px; text-transform: uppercase;
      color: rgba(255,255,255,.35);
      padding: 0 10px;
      margin: 18px 0 8px;
    }

    .sb-link {
      display: flex; align-items: center; gap: 11px;
      padding: 10px 12px;
      border-radius: var(--r-sm);
      color: rgba(255,255,255,.68);
      font-size: .84rem; font-weight: 500;
      transition: all .18s;
      position: relative;
      margin-bottom: 2px;
    }

    .sb-link i { font-size: 1rem; flex-shrink: 0; }

    .sb-link:hover {
      background: rgba(255,255,255,.09);
      color: #fff;
    }

    .sb-link.active {
      background: linear-gradient(90deg, rgba(59,130,246,.30), rgba(255,255,255,.06));
      color: #fff;
      box-shadow: inset 3px 0 0 var(--bl-3);
    }

    .sb-badge {
      margin-left: auto;
      background: var(--bl-3);
      color: #fff;
      font-size: .62rem; font-weight: 700;
      padding: 2px 7px; border-radius: 30px;
    }

    .sb-footer {
      padding: 16px 24px;
      border-top: 1px solid rgba(255,255,255,.09);
      font-size: .72rem; color: rgba(255,255,255,.35);
      display: flex; align-items: center; gap: 7px;
    }

    /* ════════════════════════════════════════════════════
       MAIN AREA
    ════════════════════════════════════════════════════ */
    .main {
      margin-left: 256px;
      min-height: 100vh;
      position: relative; z-index: 1;
    }

    /* Top bar */
    .topbar {
      position: sticky; top: 0; z-index: 100;
      height: 60px;
      background: rgba(255,253,248,.88);
      backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--cr-2);
      padding: 0 32px;
      display: flex; align-items: center; justify-content: space-between;
    }

    .topbar-left {
      display: flex; align-items: center; gap: 10px;
    }

    .topbar-crumb {
      font-size: .78rem; color: var(--tx-ghost);
    }

    .topbar-crumb span {
      color: var(--tx-dark); font-weight: 600;
    }

    .topbar-right {
      display: flex; align-items: center; gap: 14px;
    }

    .topbar-date {
      font-size: .78rem; color: var(--tx-soft);
      background: var(--cr-1);
      padding: 5px 12px; border-radius: 30px;
      border: 1px solid var(--cr-2);
    }

    /* Page content */
    .page {
      padding: 28px 32px 48px;
    }

    /* Page heading */
    .page-heading {
      display: flex; align-items: flex-start; justify-content: space-between;
      margin-bottom: 26px; gap: 16px;
    }

    .page-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.85rem; font-weight: 700;
      color: var(--tx-dark); line-height: 1.1;
    }

    .page-title small {
      display: block;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: .78rem; font-weight: 400;
      color: var(--tx-soft); margin-top: 3px;
    }

    /* ════════════════════════════════════════════════════
       STAT CARDS
    ════════════════════════════════════════════════════ */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin-bottom: 26px;
    }

    .stat {
      background: #fff;
      border: 1px solid var(--cr-2);
      border-radius: var(--r-md);
      padding: 20px 20px 18px;
      box-shadow: var(--sh-xs);
      position: relative; overflow: hidden;
      transition: transform .2s, box-shadow .2s;
    }

    .stat:hover { transform: translateY(-3px); box-shadow: var(--sh-md); }

    .stat-orb {
      position: absolute; top: -20px; right: -20px;
      width: 90px; height: 90px;
      border-radius: 50%;
      opacity: .15;
    }

    .stat.s-total  .stat-orb { background: var(--bl-4); }
    .stat.s-belum  .stat-orb { background: #EF4444; }
    .stat.s-proses .stat-orb { background: #F59E0B; }
    .stat.s-selesai .stat-orb { background: #10B981; }

    .stat-ico {
      width: 40px; height: 40px;
      border-radius: 11px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.1rem;
      margin-bottom: 14px;
    }

    .stat.s-total  .stat-ico { background: var(--bl-0);  color: var(--bl-4); }
    .stat.s-belum  .stat-ico { background: #FEF2F2; color: #DC2626; }
    .stat.s-proses .stat-ico { background: #FFFBEB; color: #D97706; }
    .stat.s-selesai .stat-ico { background: #ECFDF5; color: #059669; }

    .stat-n {
      font-family: 'Cormorant Garamond', serif;
      font-size: 2.2rem; font-weight: 700;
      line-height: 1; color: var(--tx-dark);
    }

    .stat-lbl {
      font-size: .73rem; color: var(--tx-soft);
      font-weight: 500; margin-top: 4px;
    }

    /* ════════════════════════════════════════════════════
       PANEL / CARD
    ════════════════════════════════════════════════════ */
    .panel {
      background: #fff;
      border: 1px solid var(--cr-2);
      border-radius: var(--r-lg);
      box-shadow: var(--sh-sm);
      overflow: hidden;
    }

    .panel-head {
      padding: 16px 22px;
      border-bottom: 1px solid var(--cr-1);
      background: linear-gradient(90deg, var(--cr-0), #fff);
      display: flex; align-items: center; justify-content: space-between;
    }

    .panel-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.1rem; font-weight: 600;
      color: var(--tx-dark);
      display: flex; align-items: center; gap: 8px;
    }

    .panel-title i { color: var(--bl-4); font-size: 1rem; }

    .panel-body { padding: 22px; }

    /* ════════════════════════════════════════════════════
       FILTER BAR
    ════════════════════════════════════════════════════ */
    .filter-bar {
      display: flex; gap: 10px; flex-wrap: wrap;
      padding: 14px 20px;
      background: var(--cr-0);
      border-bottom: 1px solid var(--cr-1);
    }

    .filter-input {
      flex: 1; min-width: 200px;
      border: 1.5px solid var(--cr-2);
      border-radius: var(--r-sm);
      padding: 8px 14px 8px 36px;
      font-family: inherit; font-size: .84rem;
      color: var(--tx-dark);
      background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E") no-repeat 12px center;
      transition: all .18s;
    }

    .filter-input:focus {
      outline: none;
      border-color: var(--bl-3);
      box-shadow: 0 0 0 3px rgba(59,130,246,.12);
    }

    .filter-sel {
      min-width: 150px;
      border: 1.5px solid var(--cr-2);
      border-radius: var(--r-sm);
      padding: 8px 14px;
      font-family: inherit; font-size: .84rem;
      color: var(--tx-dark);
      background: #fff;
      cursor: pointer;
      transition: all .18s;
    }

    .filter-sel:focus {
      outline: none;
      border-color: var(--bl-3);
      box-shadow: 0 0 0 3px rgba(59,130,246,.12);
    }

    .filter-btn {
      padding: 8px 16px;
      border-radius: var(--r-sm);
      border: none; cursor: pointer;
      font-family: inherit; font-size: .84rem; font-weight: 600;
      transition: all .18s;
    }

    .filter-btn.primary {
      background: var(--bl-4); color: #fff;
      box-shadow: 0 3px 10px rgba(29,78,216,.28);
    }

    .filter-btn.primary:hover { background: var(--bl-5); }

    .filter-btn.ghost {
      background: var(--cr-2); color: var(--tx-mid);
    }

    .filter-btn.ghost:hover { background: var(--cr-3); }

    /* ════════════════════════════════════════════════════
       TABLE
    ════════════════════════════════════════════════════ */
    .tbl { width: 100%; border-collapse: collapse; }

    .tbl thead th {
      padding: 11px 16px;
      text-align: left;
      font-size: .68rem; font-weight: 700;
      text-transform: uppercase; letter-spacing: .9px;
      color: var(--tx-soft);
      background: var(--cr-0);
      border-bottom: 2px solid var(--cr-2);
    }

    .tbl tbody td {
      padding: 14px 16px;
      vertical-align: middle;
      border-bottom: 1px solid var(--cr-1);
      font-size: .855rem;
    }

    .tbl tbody tr:last-child td { border-bottom: none; }

    .tbl tbody tr {
      transition: background .14s;
    }

    .tbl tbody tr:hover td { background: var(--cr-0); }

    /* Task title cell */
    .t-title { font-weight: 600; color: var(--tx-dark); }
    .t-meta { font-size: .75rem; color: var(--tx-ghost); margin-top: 2px; }

    /* ════════════════════════════════════════════════════
       BADGES
    ════════════════════════════════════════════════════ */
    .badge {
      display: inline-flex; align-items: center; gap: 5px;
      padding: 4px 10px; border-radius: 30px;
      font-size: .70rem; font-weight: 700; letter-spacing: .2px;
    }

    .badge::before {
      content: ''; width: 5px; height: 5px;
      border-radius: 50%; background: currentColor; opacity: .7;
    }

    /* Status */
    .b-belum   { background: #FEF2F2; color: #B91C1C; }
    .b-proses  { background: #FFFBEB; color: #92400E; }
    .b-selesai { background: #ECFDF5; color: #065F46; }

    /* Prioritas */
    .bp-rendah { background: var(--bl-0); color: var(--bl-5); }
    .bp-sedang { background: #FFF7ED; color: #9A3412; }
    .bp-tinggi { background: #FDF2F8; color: #831843; }

    /* Kategori tag */
    .ktag {
      background: var(--bl-0);
      color: var(--bl-5);
      font-size: .70rem; font-weight: 600;
      padding: 3px 9px; border-radius: 6px;
    }

    /* ════════════════════════════════════════════════════
       ACTION BUTTONS
    ════════════════════════════════════════════════════ */
    .acts { display: flex; align-items: center; gap: 5px; }

    .act-btn {
      width: 30px; height: 30px;
      border: none; border-radius: 8px;
      display: inline-flex; align-items: center; justify-content: center;
      font-size: .82rem; cursor: pointer;
      transition: all .16s;
    }

    .act-view   { background: var(--cr-1); color: var(--tx-mid); }
    .act-edit   { background: var(--bl-0); color: var(--bl-4); }
    .act-delete { background: #FEF2F2; color: #DC2626; }

    .act-view:hover   { background: var(--cr-2); }
    .act-edit:hover   { background: var(--bl-1); }
    .act-delete:hover { background: #FEE2E2; }

    /* ════════════════════════════════════════════════════
       PRIMARY BUTTON
    ════════════════════════════════════════════════════ */
    .btn-main {
      display: inline-flex; align-items: center; gap: 7px;
      background: linear-gradient(135deg, var(--bl-4), var(--bl-5));
      color: #fff;
      padding: 10px 20px;
      border: none; border-radius: var(--r-sm);
      font-family: inherit; font-size: .855rem; font-weight: 600;
      cursor: pointer; text-decoration: none;
      box-shadow: 0 4px 14px rgba(29,78,216,.32);
      transition: all .2s;
    }

    .btn-main:hover {
      background: linear-gradient(135deg, var(--bl-5), var(--bl-6));
      box-shadow: 0 6px 20px rgba(29,78,216,.40);
      transform: translateY(-1px);
      color: #fff;
    }

    .btn-sec {
      display: inline-flex; align-items: center; gap: 7px;
      background: var(--cr-1);
      color: var(--tx-mid);
      padding: 10px 18px;
      border: 1.5px solid var(--cr-2); border-radius: var(--r-sm);
      font-family: inherit; font-size: .855rem; font-weight: 500;
      cursor: pointer; text-decoration: none;
      transition: all .18s;
    }

    .btn-sec:hover { background: var(--cr-2); color: var(--tx-dark); }

    .btn-danger {
      display: inline-flex; align-items: center; gap: 7px;
      background: #FEF2F2;
      color: #DC2626;
      padding: 10px 18px;
      border: 1.5px solid #FECACA; border-radius: var(--r-sm);
      font-family: inherit; font-size: .855rem; font-weight: 600;
      cursor: pointer; text-decoration: none;
      transition: all .18s;
    }

    .btn-danger:hover { background: #FEE2E2; }

    /* ════════════════════════════════════════════════════
       FORMS
    ════════════════════════════════════════════════════ */
    .form-row { margin-bottom: 20px; }

    .form-row.grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .flabel {
      display: block;
      font-size: .72rem; font-weight: 700;
      text-transform: uppercase; letter-spacing: .7px;
      color: var(--tx-soft);
      margin-bottom: 7px;
    }

    .flabel .req { color: #DC2626; margin-left: 2px; }

    .finput, .fselect, .ftextarea {
      width: 100%;
      border: 1.5px solid var(--cr-2);
      border-radius: var(--r-sm);
      padding: 10px 14px;
      font-family: inherit; font-size: .875rem;
      color: var(--tx-dark);
      background: var(--cr-0);
      transition: all .18s;
    }

    .finput:focus, .fselect:focus, .ftextarea:focus {
      outline: none;
      border-color: var(--bl-3);
      background: #fff;
      box-shadow: 0 0 0 3px rgba(59,130,246,.10);
    }

    .ftextarea { resize: vertical; min-height: 110px; line-height: 1.6; }

    .ferror {
      font-size: .76rem; color: #DC2626;
      margin-top: 5px;
      display: flex; align-items: center; gap: 4px;
    }

    .fhint { font-size: .74rem; color: var(--tx-ghost); margin-top: 4px; }

    /* ════════════════════════════════════════════════════
       ALERTS / FLASH
    ════════════════════════════════════════════════════ */
    .flash {
      display: flex; align-items: center; gap: 10px;
      padding: 12px 16px; border-radius: var(--r-sm);
      font-size: .855rem; font-weight: 500;
      margin-bottom: 20px;
      animation: fadeSlide .35s ease;
    }

    .flash.success { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
    .flash.error   { background: #FEF2F2; color: #B91C1C; border: 1px solid #FCA5A5; }

    @keyframes fadeSlide {
      from { opacity: 0; transform: translateY(-8px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* ════════════════════════════════════════════════════
       EMPTY STATE
    ════════════════════════════════════════════════════ */
    .empty {
      text-align: center; padding: 56px 24px;
    }

    .empty-ico {
      width: 68px; height: 68px;
      background: var(--cr-1); border: 2px solid var(--cr-2);
      border-radius: 20px;
      display: inline-flex; align-items: center; justify-content: center;
      font-size: 1.8rem; color: var(--tx-ghost);
      margin-bottom: 16px;
    }

    .empty h6 { font-size: .95rem; font-weight: 600; color: var(--tx-mid); margin-bottom: 6px; }
    .empty p  { font-size: .82rem; color: var(--tx-ghost); margin-bottom: 18px; }

    /* ════════════════════════════════════════════════════
       DETAIL VIEW
    ════════════════════════════════════════════════════ */
    .detail-item {
      display: grid;
      grid-template-columns: 150px 1fr;
      gap: 12px;
      padding: 14px 0;
      border-bottom: 1px solid var(--cr-1);
      font-size: .875rem;
    }

    .detail-item:last-child { border-bottom: none; }

    .dk {
      font-size: .70rem; font-weight: 700;
      text-transform: uppercase; letter-spacing: .7px;
      color: var(--tx-ghost);
      padding-top: 2px;
    }

    .dv { color: var(--tx-dark); }

    /* ════════════════════════════════════════════════════
       PAGINATION
    ════════════════════════════════════════════════════ */
    .pagi {
      display: flex; align-items: center; justify-content: space-between;
      padding: 14px 20px;
      border-top: 1px solid var(--cr-1);
      font-size: .78rem; color: var(--tx-soft);
    }

    .pagi .page-link {
      display: inline-flex; align-items: center; justify-content: center;
      width: 30px; height: 30px;
      border-radius: 8px; margin: 0 2px;
      border: 1.5px solid var(--cr-2);
      color: var(--tx-mid);
      font-size: .80rem;
      transition: all .16s;
    }

    .pagi .page-link:hover { background: var(--bl-0); border-color: var(--bl-2); }
    .pagi .page-item.active .page-link {
      background: var(--bl-4); border-color: var(--bl-4); color: #fff;
    }

    /* ════════════════════════════════════════════════════
       BACK LINK
    ════════════════════════════════════════════════════ */
    .back-link {
      display: inline-flex; align-items: center; gap: 6px;
      font-size: .80rem; color: var(--tx-ghost);
      margin-bottom: 20px;
      transition: color .16s;
    }

    .back-link:hover { color: var(--bl-4); }

    /* ════════════════════════════════════════════════════
       DEADLINE WARNING
    ════════════════════════════════════════════════════ */
    .late { color: #DC2626; font-weight: 600; }
    .late i { font-size: .8rem; }

    /* ════════════════════════════════════════════════════
       DIVIDER
    ════════════════════════════════════════════════════ */
    .divider {
      border: none;
      border-top: 1px solid var(--cr-2);
      margin: 24px 0;
    }

    /* ════════════════════════════════════════════════════
       RESPONSIVE
    ════════════════════════════════════════════════════ */
    @media (max-width: 900px) {
      .stats-grid { grid-template-columns: repeat(2,1fr); }
    }

    @media (max-width: 680px) {
      .sidebar { display: none; }
      .main    { margin-left: 0; }
      .page    { padding: 18px 16px 40px; }
      .form-row.grid-2 { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<!-- ═══════ SIDEBAR ═══════ -->
<aside class="sidebar">
  <div class="sb-brand">
    <div class="sb-brand-logo">
      <div class="sb-brand-icon"><i class="bi bi-check2-square"></i></div>
      <span class="sb-brand-name">TaskMaster</span>
    </div>
    <div class="sb-brand-sub">Manajemen Tugas</div>
  </div>

  <nav class="sb-nav">
    <div class="sb-section">Utama</div>

    <a href="{{ route('tasks.index') }}"
       class="sb-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}">
      <i class="bi bi-grid"></i> Dashboard
    </a>

    <a href="{{ route('tasks.create') }}"
       class="sb-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}">
      <i class="bi bi-plus-circle"></i> Tambah Tugas
    </a>

    <div class="sb-section" style="margin-top:22px;">Akses Cepat</div>

    <a href="{{ route('tasks.index', ['status' => 'belum']) }}"
       class="sb-link {{ request('status') === 'belum' ? 'active' : '' }}">
      <i class="bi bi-hourglass" style="color:#F87171;"></i>
      Belum Mulai
    </a>

    <a href="{{ route('tasks.index', ['status' => 'proses']) }}"
       class="sb-link {{ request('status') === 'proses' ? 'active' : '' }}">
      <i class="bi bi-arrow-repeat" style="color:#FCD34D;"></i>
      Dalam Proses
    </a>

    <a href="{{ route('tasks.index', ['status' => 'selesai']) }}"
       class="sb-link {{ request('status') === 'selesai' ? 'active' : '' }}">
      <i class="bi bi-check-circle" style="color:#6EE7B7;"></i>
      Selesai
    </a>

    <a href="{{ route('tasks.index', ['prioritas' => 'tinggi']) }}"
       class="sb-link {{ request('prioritas') === 'tinggi' ? 'active' : '' }}">
      <i class="bi bi-flag" style="color:#F9A8D4;"></i>
      Prioritas Tinggi
    </a>
  </nav>

  <div class="sb-footer">
    <i class="bi bi-database"></i>
    Laravel · phpMyAdmin Laragon
  </div>
</aside>

<!-- ═══════ MAIN ═══════ -->
<div class="main">

  <!-- Topbar -->
  <div class="topbar">
    <div class="topbar-left">
      <div class="topbar-crumb">
        <span>@yield('page-title', 'Dashboard')</span>
      </div>
    </div>
    <div class="topbar-right">
      <div class="topbar-date">
        <i class="bi bi-calendar3" style="margin-right:5px;"></i>
        {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}
      </div>
    </div>
  </div>

  <!-- Flash Messages -->
  <div class="page" style="padding-bottom:0; padding-top:16px;">
    @if(session('success'))
      <div class="flash success">
        <i class="bi bi-check-circle-fill" style="font-size:1rem;"></i>
        {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="flash error">
        <i class="bi bi-exclamation-circle-fill" style="font-size:1rem;"></i>
        {{ session('error') }}
      </div>
    @endif
  </div>

  <!-- Content -->
  <div class="page" style="padding-top:10px;">
    @yield('content')
  </div>

</div><!-- /main -->

@stack('scripts')
</body>
</html>

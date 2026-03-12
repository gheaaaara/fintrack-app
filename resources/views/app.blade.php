<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FinTrack 💰</title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    --pink:    #FF6B9D;
    --pink2:   #ff4081;
    --purple:  #A855F7;
    --purple2: #7C3AED;
    --blue:    #3B82F6;
    --blue2:   #1D4ED8;
    --teal:    #14B8A6;
    --orange:  #F97316;
    --yellow:  #FBBF24;
    --green:   #22C55E;
    --red:     #EF4444;
    --bg:      #FDF4FF;
    --white:   #FFFFFF;
    --surface: #FFF0FB;
    --border:  #F3C6F1;
    --text:    #2D1B4E;
    --muted:   #9B7BB8;
    --grad1: linear-gradient(135deg, #FF6B9D, #A855F7, #3B82F6);
    --grad2: linear-gradient(135deg, #22C55E, #14B8A6);
    --grad3: linear-gradient(135deg, #EF4444, #F97316);
    --grad-admin: linear-gradient(135deg, #A855F7, #3B82F6);
  }
  * { margin:0; padding:0; box-sizing:border-box; }
  body {
    font-family: 'Nunito', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
  }

  /* ── BG DECORATION ── */
  body::before {
    content: '';
    position: fixed; inset: 0; z-index: 0;
    background:
      radial-gradient(circle at 10% 20%, rgba(255,107,157,0.08) 0%, transparent 40%),
      radial-gradient(circle at 90% 80%, rgba(168,85,247,0.08) 0%, transparent 40%),
      radial-gradient(circle at 50% 50%, rgba(59,130,246,0.05) 0%, transparent 60%);
    pointer-events: none;
  }

  .page { display:none; min-height:100vh; position:relative; z-index:1; }
  .page.active { display:flex; }

  /* ══════════════════════════════
     AUTH
  ══════════════════════════════ */
  #auth-page { align-items:center; justify-content:center; padding:2rem; }
  .auth-card {
    background: var(--white);
    border-radius: 28px;
    padding: 2.5rem;
    width: 100%; max-width: 420px;
    box-shadow: 0 20px 60px rgba(168,85,247,0.15);
    border: 2px solid var(--border);
  }
  .auth-logo { text-align:center; margin-bottom:2rem; }
  .logo-icon {
    width:72px; height:72px;
    background: var(--grad1);
    border-radius: 22px;
    display: inline-flex; align-items:center; justify-content:center;
    font-size:2rem; margin-bottom:1rem;
    box-shadow: 0 8px 24px rgba(255,107,157,0.4);
    animation: bounce 2s infinite;
  }
  @keyframes bounce { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }
  .auth-logo h1 {
    font-family: 'Fredoka', sans-serif;
    font-size: 2.2rem; font-weight: 700;
    background: var(--grad1);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
  }
  .auth-logo p { color:var(--muted); font-size:0.9rem; margin-top:0.25rem; }

  .auth-tabs {
    display:flex; background:var(--surface);
    border-radius:14px; padding:4px; margin-bottom:1.5rem;
    border: 1px solid var(--border);
  }
  .auth-tab {
    flex:1; padding:0.6rem; border:none;
    background:transparent; color:var(--muted);
    border-radius:10px; cursor:pointer;
    font-family:'Nunito',sans-serif; font-size:0.9rem; font-weight:600;
    transition:all 0.2s;
  }
  .auth-tab.active { background:var(--grad1); color:white; }

  .form-group { margin-bottom:1.1rem; }
  .form-group label {
    display:block; font-size:0.82rem; color:var(--muted);
    margin-bottom:0.4rem; font-weight:700;
    text-transform:uppercase; letter-spacing:0.05em;
  }
  .form-group input, .form-group select, .form-group textarea {
    width:100%; padding:0.8rem 1rem;
    background:var(--surface); border:2px solid var(--border);
    border-radius:12px; color:var(--text);
    font-family:'Nunito',sans-serif; font-size:0.95rem;
    transition:all 0.2s; outline:none;
  }
  .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
    border-color:var(--pink); box-shadow:0 0 0 3px rgba(255,107,157,0.15);
  }
  .form-group select option { background:white; }
  .form-group textarea { resize:vertical; min-height:70px; }

  .btn-primary {
    width:100%; padding:0.9rem;
    background:var(--grad1); border:none;
    border-radius:14px; color:white;
    font-family:'Fredoka',sans-serif;
    font-size:1.1rem; font-weight:600;
    cursor:pointer; transition:all 0.2s;
    box-shadow:0 6px 20px rgba(255,107,157,0.35);
    letter-spacing:0.02em;
  }
  .btn-primary:hover { transform:translateY(-2px); box-shadow:0 10px 28px rgba(255,107,157,0.45); }
  .btn-primary:disabled { opacity:0.6; cursor:not-allowed; transform:none; }

  .alert {
    padding:0.75rem 1rem; border-radius:12px;
    font-size:0.875rem; margin-bottom:1rem; font-weight:600;
  }
  .alert-error { background:rgba(239,68,68,0.1); border:2px solid rgba(239,68,68,0.2); color:var(--red); }
  .alert-success { background:rgba(34,197,94,0.1); border:2px solid rgba(34,197,94,0.2); color:var(--green); }

  /* ══════════════════════════════
     DASHBOARD
  ══════════════════════════════ */
  #dashboard-page { flex-direction:column; }

  .navbar {
    position:sticky; top:0; z-index:100;
    background:rgba(255,255,255,0.9);
    backdrop-filter:blur(20px);
    border-bottom:2px solid var(--border);
    padding:1rem 2rem;
    display:flex; align-items:center; justify-content:space-between;
  }
  .nav-logo {
    font-family:'Fredoka',sans-serif;
    font-size:1.6rem; font-weight:700;
    background:var(--grad1);
    -webkit-background-clip:text; -webkit-text-fill-color:transparent;
    display:flex; align-items:center; gap:0.4rem;
  }
  .admin-badge {
    display:inline-block; padding:0.2rem 0.7rem;
    background:var(--grad-admin); color:white;
    border-radius:20px; font-size:0.72rem;
    font-family:'Fredoka',sans-serif; font-weight:600;
    vertical-align:middle; margin-left:0.5rem;
  }
  .nav-right { display:flex; align-items:center; gap:1rem; }
  .nav-user { font-size:0.875rem; color:var(--muted); font-weight:600; }
  .btn-logout {
    padding:0.5rem 1.2rem;
    background:rgba(239,68,68,0.1);
    border:2px solid rgba(239,68,68,0.2);
    border-radius:10px; color:var(--red);
    cursor:pointer; font-size:0.875rem;
    font-family:'Nunito',sans-serif; font-weight:700;
    transition:all 0.2s;
  }
  .btn-logout:hover { background:rgba(239,68,68,0.2); }

  .main-content { padding:2rem; max-width:1100px; margin:0 auto; width:100%; }

  /* SUMMARY */
  .summary-grid {
    display:grid; grid-template-columns:repeat(3,1fr);
    gap:1.2rem; margin-bottom:2rem;
  }
  .summary-card {
    border-radius:22px; padding:1.6rem;
    position:relative; overflow:hidden;
    transition:transform 0.2s;
    border:2px solid transparent;
  }
  .summary-card:hover { transform:translateY(-4px); }
  .card-saldo { background:linear-gradient(135deg,#FF6B9D,#A855F7); color:white; }
  .card-masuk { background:linear-gradient(135deg,#22C55E,#14B8A6); color:white; }
  .card-keluar { background:linear-gradient(135deg,#EF4444,#F97316); color:white; }
  .summary-card .card-emoji { font-size:2rem; margin-bottom:0.8rem; }
  .summary-card .card-label {
    font-size:0.78rem; opacity:0.85;
    text-transform:uppercase; letter-spacing:0.08em;
    font-weight:700; margin-bottom:0.3rem;
  }
  .summary-card .card-value {
    font-family:'Fredoka',sans-serif;
    font-size:1.7rem; font-weight:700;
  }
  .card-deco {
    position:absolute; right:-20px; bottom:-20px;
    font-size:5rem; opacity:0.15; pointer-events:none;
  }

  /* ADMIN USER STATS */
  .admin-section {
    background:white; border-radius:20px;
    border:2px solid var(--border);
    padding:1.5rem; margin-bottom:2rem;
  }
  .admin-section-title {
    font-family:'Fredoka',sans-serif;
    font-size:1.1rem; color:var(--purple);
    margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem;
  }
  .user-pills { display:flex; flex-wrap:wrap; gap:0.6rem; }
  .user-pill {
    padding:0.4rem 1rem;
    background:var(--surface); border:2px solid var(--border);
    border-radius:20px; font-size:0.82rem; font-weight:600;
    cursor:pointer; transition:all 0.2s; color:var(--text);
  }
  .user-pill:hover, .user-pill.active {
    background:var(--grad-admin); color:white; border-color:transparent;
  }
  .user-pill.all.active { background:var(--grad1); }

  /* SECTION HEADER */
  .section-header {
    display:flex; align-items:center;
    justify-content:space-between; margin-bottom:1.2rem;
  }
  .section-title {
    font-family:'Fredoka',sans-serif;
    font-size:1.3rem; font-weight:700;
  }
  .btn-add {
    display:flex; align-items:center; gap:0.5rem;
    padding:0.6rem 1.4rem;
    background:var(--grad1); border:none;
    border-radius:14px; color:white;
    font-family:'Fredoka',sans-serif;
    font-size:0.95rem; font-weight:600;
    cursor:pointer; transition:all 0.2s;
    box-shadow:0 4px 14px rgba(255,107,157,0.35);
  }
  .btn-add:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(255,107,157,0.45); }

  /* FILTER */
  .filter-bar { display:flex; gap:0.6rem; flex-wrap:wrap; margin-bottom:1.2rem; }
  .filter-btn {
    padding:0.4rem 1rem;
    background:white; border:2px solid var(--border);
    border-radius:20px; color:var(--muted);
    cursor:pointer; font-size:0.82rem; font-weight:600;
    font-family:'Nunito',sans-serif; transition:all 0.2s;
  }
  .filter-btn.active { background:var(--grad1); color:white; border-color:transparent; }
  .filter-btn.active-masuk { background:var(--grad2); color:white; border-color:transparent; }
  .filter-btn.active-keluar { background:var(--grad3); color:white; border-color:transparent; }

  /* TRANSAKSI LIST */
  .transaksi-list { display:flex; flex-direction:column; gap:0.8rem; }
  .transaksi-item {
    background:white; border:2px solid var(--border);
    border-radius:18px; padding:1.1rem 1.3rem;
    display:flex; align-items:center; gap:1rem;
    transition:all 0.2s;
  }
  .transaksi-item:hover { border-color:var(--pink); transform:translateX(4px); box-shadow:0 4px 16px rgba(255,107,157,0.1); }
  .transaksi-dot {
    width:46px; height:46px; border-radius:14px;
    display:flex; align-items:center; justify-content:center;
    font-size:1.2rem; flex-shrink:0;
  }
  .dot-masuk { background:linear-gradient(135deg,rgba(34,197,94,0.15),rgba(20,184,166,0.15)); }
  .dot-keluar { background:linear-gradient(135deg,rgba(239,68,68,0.15),rgba(249,115,22,0.15)); }
  .transaksi-info { flex:1; min-width:0; }
  .transaksi-judul { font-weight:700; font-size:0.95rem; }
  .transaksi-meta {
    font-size:0.78rem; color:var(--muted);
    margin-top:0.2rem; display:flex; gap:0.5rem; flex-wrap:wrap;
  }
  .transaksi-owner {
    font-size:0.72rem; color:var(--purple);
    font-weight:700; background:rgba(168,85,247,0.1);
    padding:0.1rem 0.5rem; border-radius:6px;
  }
  .badge {
    display:inline-block; padding:0.15rem 0.6rem;
    border-radius:8px; font-size:0.72rem; font-weight:700;
  }
  .badge-masuk { background:rgba(34,197,94,0.12); color:var(--green); }
  .badge-keluar { background:rgba(239,68,68,0.12); color:var(--red); }
  .transaksi-jumlah {
    font-family:'Fredoka',sans-serif;
    font-size:1.05rem; font-weight:700; flex-shrink:0;
  }
  .jumlah-masuk { color:var(--green); }
  .jumlah-keluar { color:var(--red); }
  .transaksi-actions { display:flex; gap:0.4rem; flex-shrink:0; }
  .btn-action {
    width:34px; height:34px; border-radius:10px;
    border:2px solid var(--border); background:var(--surface);
    cursor:pointer; display:flex; align-items:center;
    justify-content:center; font-size:0.85rem;
    transition:all 0.2s; color:var(--muted);
  }
  .btn-action:hover { border-color:var(--pink); background:rgba(255,107,157,0.1); }
  .btn-action.del:hover { border-color:var(--red); background:rgba(239,68,68,0.1); }

  .empty-state {
    text-align:center; padding:4rem 2rem; color:var(--muted);
  }
  .empty-state .empty-icon { font-size:4rem; margin-bottom:1rem; }
  .empty-state p { font-size:0.95rem; font-weight:600; }

  /* MODAL */
  .modal-overlay {
    display:none; position:fixed; inset:0; z-index:200;
    background:rgba(45,27,78,0.4); backdrop-filter:blur(6px);
    align-items:center; justify-content:center; padding:1rem;
  }
  .modal-overlay.open { display:flex; }
  .modal {
    background:white; border-radius:24px;
    padding:2rem; width:100%; max-width:480px;
    max-height:90vh; overflow-y:auto;
    box-shadow:0 30px 70px rgba(168,85,247,0.25);
    border:2px solid var(--border);
  }
  .modal-header {
    display:flex; align-items:center;
    justify-content:space-between; margin-bottom:1.5rem;
  }
  .modal-title { font-family:'Fredoka',sans-serif; font-size:1.3rem; font-weight:700; }
  .btn-close {
    width:34px; height:34px; background:var(--surface);
    border:2px solid var(--border); border-radius:10px;
    cursor:pointer; color:var(--muted); font-size:1rem;
    display:flex; align-items:center; justify-content:center;
    transition:all 0.2s;
  }
  .btn-close:hover { color:var(--red); border-color:var(--red); }

  .tipe-toggle { display:flex; gap:0.5rem; margin-bottom:1.2rem; }
  .tipe-btn {
    flex:1; padding:0.7rem; border-radius:14px;
    border:2px solid var(--border); background:var(--surface);
    color:var(--muted); cursor:pointer;
    font-family:'Nunito',sans-serif; font-size:0.9rem; font-weight:700;
    transition:all 0.2s;
  }
  .tipe-btn.active-masuk { background:var(--grad2); color:white; border-color:transparent; }
  .tipe-btn.active-keluar { background:var(--grad3); color:white; border-color:transparent; }

  .loading {
    display:inline-block; width:18px; height:18px;
    border:3px solid rgba(255,255,255,0.3);
    border-radius:50%; border-top-color:white;
    animation:spin 0.6s linear infinite;
  }
  @keyframes spin { to { transform:rotate(360deg); } }

  @media(max-width:640px) {
    .summary-grid { grid-template-columns:1fr; }
    .auth-card { padding:1.8rem 1.3rem; }
    .main-content { padding:1rem; }
    .navbar { padding:0.8rem 1rem; }
  }
</style>
</head>
<body>

<!-- ══ AUTH PAGE ══ -->
<div id="auth-page" class="page active">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="logo-icon">💰</div>
      <h1>FinTrack</h1>
      <p>Kelola keuangan dengan ceria! ✨</p>
    </div>
    <div class="auth-tabs">
      <button class="auth-tab active" onclick="switchTab('login')">Masuk</button>
      <button class="auth-tab" onclick="switchTab('register')">Daftar</button>
    </div>
    <div id="auth-alert"></div>

    <!-- Login -->
    <div id="login-form">
      <div class="form-group">
        <label>📧 Email</label>
        <input type="email" id="login-email" placeholder="email@kamu.com">
      </div>
      <div class="form-group">
        <label>🔒 Password</label>
        <input type="password" id="login-password" placeholder="••••••••">
      </div>
      <button class="btn-primary" onclick="doLogin()" id="btn-login">Masuk Sekarang 🚀</button>
    </div>

    <!-- Register -->
    <div id="register-form" style="display:none">
      <div class="form-group">
        <label>👤 Nama Lengkap</label>
        <input type="text" id="reg-name" placeholder="Nama kamu">
      </div>
      <div class="form-group">
        <label>📧 Email</label>
        <input type="email" id="reg-email" placeholder="email@kamu.com">
      </div>
      <div class="form-group">
        <label>🔒 Password</label>
        <input type="password" id="reg-password" placeholder="Min. 6 karakter">
      </div>
      <div class="form-group">
        <label>🔒 Konfirmasi Password</label>
        <input type="password" id="reg-confirm" placeholder="Ulangi password">
      </div>
      <button class="btn-primary" onclick="doRegister()" id="btn-register">Daftar Sekarang ✨</button>
    </div>
  </div>
</div>

<!-- ══ DASHBOARD PAGE ══ -->
<div id="dashboard-page" class="page">
  <nav class="navbar">
    <div class="nav-logo">
      💰 FinTrack
      <span id="admin-badge" class="admin-badge" style="display:none">👑 Admin</span>
    </div>
    <div class="nav-right">
      <span class="nav-user" id="nav-username"></span>
      <button class="btn-logout" onclick="doLogout()">Keluar 👋</button>
    </div>
  </nav>

  <div class="main-content">
    <!-- Summary -->
    <div class="summary-grid">
      <div class="summary-card card-saldo">
        <div class="card-emoji">💳</div>
        <div class="card-label">Saldo Saat Ini</div>
        <div class="card-value" id="val-saldo">Rp 0</div>
        <div class="card-deco">💰</div>
      </div>
      <div class="summary-card card-masuk">
        <div class="card-emoji">📈</div>
        <div class="card-label">Total Pemasukan</div>
        <div class="card-value" id="val-masuk">Rp 0</div>
        <div class="card-deco">🤑</div>
      </div>
      <div class="summary-card card-keluar">
        <div class="card-emoji">📉</div>
        <div class="card-label">Total Pengeluaran</div>
        <div class="card-value" id="val-keluar">Rp 0</div>
        <div class="card-deco">💸</div>
      </div>
    </div>

    <!-- Admin: filter by user -->
    <div class="admin-section" id="admin-section" style="display:none">
      <div class="admin-section-title">👑 Filter by Pengguna</div>
      <div class="user-pills" id="user-pills"></div>
    </div>

    <!-- Transaksi -->
    <div class="section-header">
      <div class="section-title">📋 Riwayat Transaksi</div>
      <button class="btn-add" onclick="openModal()">✨ Tambah</button>
    </div>

    <div class="filter-bar">
      <button class="filter-btn active" onclick="setFilter('semua',this)">🌈 Semua</button>
      <button class="filter-btn" onclick="setFilter('pemasukan',this)">📈 Pemasukan</button>
      <button class="filter-btn" onclick="setFilter('pengeluaran',this)">📉 Pengeluaran</button>
    </div>

    <div class="transaksi-list" id="transaksi-list">
      <div class="empty-state">
        <div class="empty-icon">💸</div>
        <p>Belum ada transaksi nih!</p>
      </div>
    </div>
  </div>
</div>

<!-- ══ MODAL ══ -->
<div class="modal-overlay" id="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="modal-title">✨ Tambah Transaksi</div>
      <button class="btn-close" onclick="closeModal()">✕</button>
    </div>
    <div id="modal-alert"></div>

    <div class="tipe-toggle">
      <button class="tipe-btn active-masuk" id="btn-tipe-masuk" onclick="setTipe('pemasukan')">📈 Pemasukan</button>
      <button class="tipe-btn" id="btn-tipe-keluar" onclick="setTipe('pengeluaran')">📉 Pengeluaran</button>
    </div>

    <input type="hidden" id="edit-id">
    <input type="hidden" id="form-tipe" value="pemasukan">

    <!-- Admin: pilih user -->
    <div class="form-group" id="field-user" style="display:none">
      <label>👤 Untuk Pengguna</label>
      <select id="form-user-id"></select>
    </div>

    <div class="form-group">
      <label>📝 Judul Transaksi</label>
      <input type="text" id="form-judul" placeholder="Contoh: Gaji Bulan Maret">
    </div>
    <div class="form-group">
      <label>💵 Jumlah (Rp)</label>
      <input type="number" id="form-jumlah" placeholder="0" min="0">
    </div>
    <div class="form-group">
      <label>🏷️ Kategori</label>
      <select id="form-kategori"></select>
    </div>
    <div class="form-group">
      <label>📅 Tanggal</label>
      <input type="date" id="form-tanggal">
    </div>
    <div class="form-group">
      <label>📌 Catatan (opsional)</label>
      <textarea id="form-catatan" placeholder="Tambahkan catatan..."></textarea>
    </div>
    <button class="btn-primary" onclick="submitForm()" id="btn-submit">💾 Simpan</button>
  </div>
</div>

<script>
const API = '/api';
let token = localStorage.getItem('ft_token');
let currentUser = null;
let allTransaksi = [];
let allUsers = [];
let currentFilter = 'semua';
let filterUserId = null;
let editId = null;

const kategoriMap = {
  pemasukan:    ['Gaji','Freelance','Investasi','Bonus','Lainnya'],
  pengeluaran:  ['Makanan','Transport','Belanja','Tagihan','Hiburan','Kesehatan','Pendidikan','Lainnya'],
};

window.onload = () => {
  if (token) loadDashboard();
  document.getElementById('form-tanggal').value = new Date().toISOString().split('T')[0];
};

// ── AUTH ──
function switchTab(tab) {
  document.querySelectorAll('.auth-tab').forEach((t,i) =>
    t.classList.toggle('active', (tab==='login'&&i===0)||(tab==='register'&&i===1)));
  document.getElementById('login-form').style.display = tab==='login'?'block':'none';
  document.getElementById('register-form').style.display = tab==='register'?'block':'none';
  document.getElementById('auth-alert').innerHTML = '';
}

async function doLogin() {
  const btn = document.getElementById('btn-login');
  const email = document.getElementById('login-email').value;
  const password = document.getElementById('login-password').value;
  if (!email||!password) return showAlert('auth-alert','Isi email dan password!','error');
  btn.disabled = true; btn.innerHTML = '<span class="loading"></span>';
  try {
    const res = await fetch(`${API}/login`,{method:'POST',headers:h(),body:JSON.stringify({email,password})});
    const data = await res.json();
    if (!res.ok) throw new Error(data.message||'Login gagal');
    token = data.token;
    localStorage.setItem('ft_token', token);
    loadDashboard();
  } catch(e) { showAlert('auth-alert',e.message,'error'); }
  finally { btn.disabled=false; btn.innerHTML='Masuk Sekarang 🚀'; }
}

async function doRegister() {
  const btn = document.getElementById('btn-register');
  const name = document.getElementById('reg-name').value;
  const email = document.getElementById('reg-email').value;
  const password = document.getElementById('reg-password').value;
  const password_confirmation = document.getElementById('reg-confirm').value;
  if (!name||!email||!password) return showAlert('auth-alert','Lengkapi semua field!','error');
  if (password!==password_confirmation) return showAlert('auth-alert','Password tidak cocok!','error');
  btn.disabled=true; btn.innerHTML='<span class="loading"></span>';
  try {
    const res = await fetch(`${API}/register`,{method:'POST',headers:h(),body:JSON.stringify({name,email,password,password_confirmation})});
    const data = await res.json();
    if (!res.ok) throw new Error(data.message||'Registrasi gagal');
    token = data.token;
    localStorage.setItem('ft_token', token);
    loadDashboard();
  } catch(e) { showAlert('auth-alert',e.message,'error'); }
  finally { btn.disabled=false; btn.innerHTML='Daftar Sekarang ✨'; }
}

async function doLogout() {
  await apiFetch('/logout','POST');
  token=null; currentUser=null;
  localStorage.removeItem('ft_token');
  showPage('auth-page');
}

// ── DASHBOARD ──
async function loadDashboard() {
  showPage('dashboard-page');
  const me = await apiFetch('/me');
  if (!me) return;
  currentUser = me;
  document.getElementById('nav-username').textContent = `Halo, ${me.name} 👋`;

  if (me.role === 'admin') {
    document.getElementById('admin-badge').style.display = 'inline-block';
    document.getElementById('admin-section').style.display = 'block';
    document.getElementById('field-user').style.display = 'block';
  }
  await fetchTransaksi();
}

async function fetchTransaksi() {
  let url = '/transaksi';
  if (filterUserId) url += `?user_id=${filterUserId}`;
  const data = await apiFetch(url);
  if (!data) return;
  allTransaksi = data.transaksi;
  allUsers = data.users || [];
  const r = data.ringkasan;
  document.getElementById('val-saldo').textContent = formatRp(r.saldo);
  document.getElementById('val-masuk').textContent = formatRp(r.pemasukan);
  document.getElementById('val-keluar').textContent = formatRp(r.pengeluaran);

  // Render user pills (admin)
  if (currentUser?.role==='admin' && allUsers.length) {
    const pills = document.getElementById('user-pills');
    pills.innerHTML = `<button class="user-pill all ${!filterUserId?'active':''}" onclick="filterByUser(null,this)">👥 Semua User</button>` +
      allUsers.map(u => `<button class="user-pill ${filterUserId==u.id?'active':''}" onclick="filterByUser(${u.id},this)">${u.name}</button>`).join('');
    // Update modal user select
    const sel = document.getElementById('form-user-id');
    sel.innerHTML = allUsers.map(u => `<option value="${u.id}">${u.name}</option>`).join('');
  }
  renderList();
}

function filterByUser(userId, el) {
  filterUserId = userId;
  document.querySelectorAll('.user-pill').forEach(p => p.classList.remove('active'));
  el.classList.add('active');
  fetchTransaksi();
}

function renderList() {
  const list = document.getElementById('transaksi-list');
  let items = allTransaksi;
  if (currentFilter==='pemasukan') items = items.filter(t=>t.tipe==='pemasukan');
  if (currentFilter==='pengeluaran') items = items.filter(t=>t.tipe==='pengeluaran');
  if (!items.length) {
    list.innerHTML = `<div class="empty-state"><div class="empty-icon">💸</div><p>Belum ada transaksi nih!</p></div>`;
    return;
  }
  const isAdmin = currentUser?.role==='admin';
  list.innerHTML = items.map(t => `
    <div class="transaksi-item">
      <div class="transaksi-dot ${t.tipe==='pemasukan'?'dot-masuk':'dot-keluar'}">
        ${t.tipe==='pemasukan'?'📈':'📉'}
      </div>
      <div class="transaksi-info">
        <div class="transaksi-judul">${esc(t.judul)}</div>
        <div class="transaksi-meta">
          <span class="badge ${t.tipe==='pemasukan'?'badge-masuk':'badge-keluar'}">${esc(t.kategori)}</span>
          <span>${formatDate(t.tanggal)}</span>
          ${isAdmin && t.user ? `<span class="transaksi-owner">👤 ${esc(t.user.name)}</span>` : ''}
          ${t.catatan ? `<span>· ${esc(t.catatan)}</span>` : ''}
        </div>
      </div>
      <div class="transaksi-jumlah ${t.tipe==='pemasukan'?'jumlah-masuk':'jumlah-keluar'}">
        ${t.tipe==='pemasukan'?'+':'-'}${formatRp(t.jumlah)}
      </div>
      <div class="transaksi-actions">
        <button class="btn-action" onclick="openEdit(${t.id})" title="Edit">✏️</button>
        <button class="btn-action del" onclick="hapus(${t.id})" title="Hapus">🗑️</button>
      </div>
    </div>
  `).join('');
}

function setFilter(f, el) {
  currentFilter = f;
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active','active-masuk','active-keluar'));
  if (f==='semua') el.classList.add('active');
  else if (f==='pemasukan') el.classList.add('active-masuk');
  else el.classList.add('active-keluar');
  renderList();
}

// ── MODAL ──
function openModal() {
  editId = null;
  document.getElementById('modal-title').textContent = '✨ Tambah Transaksi';
  document.getElementById('edit-id').value = '';
  document.getElementById('form-judul').value = '';
  document.getElementById('form-jumlah').value = '';
  document.getElementById('form-catatan').value = '';
  document.getElementById('form-tanggal').value = new Date().toISOString().split('T')[0];
  document.getElementById('modal-alert').innerHTML = '';
  setTipe('pemasukan');
  document.getElementById('modal-overlay').classList.add('open');
}

function openEdit(id) {
  const t = allTransaksi.find(x=>x.id===id);
  if (!t) return;
  editId = id;
  document.getElementById('modal-title').textContent = '✏️ Edit Transaksi';
  document.getElementById('edit-id').value = id;
  document.getElementById('form-judul').value = t.judul;
  document.getElementById('form-jumlah').value = t.jumlah;
  document.getElementById('form-catatan').value = t.catatan||'';
  document.getElementById('form-tanggal').value = t.tanggal.split('T')[0];
  document.getElementById('modal-alert').innerHTML = '';
  setTipe(t.tipe);
  setTimeout(()=>{ document.getElementById('form-kategori').value = t.kategori; }, 50);
  document.getElementById('modal-overlay').classList.add('open');
}

function closeModal() { document.getElementById('modal-overlay').classList.remove('open'); }

function setTipe(tipe) {
  document.getElementById('form-tipe').value = tipe;
  document.getElementById('btn-tipe-masuk').className = 'tipe-btn'+(tipe==='pemasukan'?' active-masuk':'');
  document.getElementById('btn-tipe-keluar').className = 'tipe-btn'+(tipe==='pengeluaran'?' active-keluar':'');
  const sel = document.getElementById('form-kategori');
  sel.innerHTML = kategoriMap[tipe].map(k=>`<option value="${k}">${k}</option>`).join('');
}

async function submitForm() {
  const btn = document.getElementById('btn-submit');
  const body = {
    judul:    document.getElementById('form-judul').value,
    jumlah:   document.getElementById('form-jumlah').value,
    tipe:     document.getElementById('form-tipe').value,
    kategori: document.getElementById('form-kategori').value,
    tanggal:  document.getElementById('form-tanggal').value,
    catatan:  document.getElementById('form-catatan').value,
  };
  const userId = document.getElementById('form-user-id').value;
  if (currentUser?.role==='admin' && userId) body.user_id = userId;
  if (!body.judul||!body.jumlah||!body.tanggal)
    return showAlert('modal-alert','Judul, jumlah, dan tanggal wajib diisi!','error');
  btn.disabled=true; btn.innerHTML='<span class="loading"></span>';
  try {
    const res = editId
      ? await apiFetch(`/transaksi/${editId}`,'PUT',body)
      : await apiFetch('/transaksi','POST',body);
    if (res) { closeModal(); await fetchTransaksi(); }
  } finally { btn.disabled=false; btn.innerHTML='💾 Simpan'; }
}

async function hapus(id) {
  if (!confirm('Hapus transaksi ini?')) return;
  await apiFetch(`/transaksi/${id}`,'DELETE');
  await fetchTransaksi();
}

// ── HELPERS ──
function h() { return {'Content-Type':'application/json','Accept':'application/json','Authorization':`Bearer ${token}`}; }

async function apiFetch(endpoint, method='GET', body=null) {
  try {
    const opts = { method, headers: h() };
    if (body) opts.body = JSON.stringify(body);
    const res = await fetch(`${API}${endpoint}`, opts);
    if (res.status===401) { token=null; localStorage.removeItem('ft_token'); showPage('auth-page'); return null; }
    const data = await res.json();
    if (!res.ok) { showAlert('modal-alert', data.message||'Terjadi kesalahan','error'); return null; }
    return data;
  } catch(e) { console.error(e); return null; }
}

function showPage(id) {
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  document.getElementById(id).classList.add('active');
}
function showAlert(id, msg, type) {
  document.getElementById(id).innerHTML = `<div class="alert alert-${type}">${msg}</div>`;
}
function formatRp(n) { return 'Rp '+Number(n).toLocaleString('id-ID'); }
function formatDate(d) { return new Date(d).toLocaleDateString('id-ID',{day:'numeric',month:'short',year:'numeric'}); }
function esc(s) { return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
</script>
</body>
</html>

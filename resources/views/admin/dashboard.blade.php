@extends('layouts.app')

@section('title', 'Dashboard Admin — EvenTech')

@push('styles')
<style>
  .topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 32px;
    flex-wrap: wrap;
    gap: 16px;
  }
  .page-title h1 {
    font-family: 'Syne', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.5px;
  }
  .page-title p { color: var(--text-sub); font-size: 13px; margin-top: 3px; }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 18px;
    border-radius: var(--radius-sm);
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    border: none;
    transition: all 0.2s;
  }
  .btn-gold {
    background: linear-gradient(135deg, var(--gold-dk), var(--gold));
    color: #fff;
  }
  .btn-gold:hover { opacity: 0.9; transform: translateY(-1px); }
  .btn-ghost {
    background: var(--surface2);
    color: var(--text-sub);
    border: 1px solid var(--border);
  }
  .btn-ghost:hover { color: var(--text); border-color: rgba(200,150,62,0.3); }
  .btn-danger {
    background: rgba(255,85,114,0.12);
    color: var(--red);
    border: 1px solid rgba(255,85,114,0.2);
  }
  .btn-danger:hover { background: rgba(255,85,114,0.2); }
  .btn-sm { padding: 6px 12px; font-size: 12px; }

  /* Stats */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 32px;
  }
  .stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 22px;
    transition: transform 0.2s, box-shadow 0.2s, background 0.3s;
    position: relative;
    overflow: hidden;
  }
  .stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
  }
  .stat-card.c1::before { background: linear-gradient(90deg, var(--gold), var(--amber)); }
  .stat-card.c2::before { background: linear-gradient(90deg, var(--teal), #06B6D4); }
  .stat-card.c3::before { background: linear-gradient(90deg, var(--purple), #EC4899); }
  .stat-card.c4::before { background: linear-gradient(90deg, var(--green), #84CC16); }
  .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow); }
  .stat-icon {
    width: 42px; height: 42px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
    margin-bottom: 16px;
  }
  .stat-card.c1 .stat-icon { background: rgba(200,150,62,0.15); }
  .stat-card.c2 .stat-icon { background: rgba(45,212,191,0.12); }
  .stat-card.c3 .stat-icon { background: rgba(167,139,250,0.12); }
  .stat-card.c4 .stat-icon { background: rgba(34,197,94,0.12); }
  .stat-num {
    font-family: 'Syne', sans-serif;
    font-size: 32px;
    font-weight: 800;
    letter-spacing: -1px;
    line-height: 1;
  }
  .stat-card.c1 .stat-num { color: var(--gold-lt); }
  .stat-card.c2 .stat-num { color: var(--teal); }
  .stat-card.c3 .stat-num { color: var(--purple); }
  .stat-card.c4 .stat-num { color: var(--green); }
  .stat-label { color: var(--text-sub); font-size: 13px; margin-top: 4px; }

  /* Tabs */
  .tabs {
    display: flex;
    gap: 4px;
    background: var(--surface);
    border-radius: var(--radius-sm);
    padding: 4px;
    margin-bottom: 24px;
    width: fit-content;
    border: 1px solid var(--border);
    transition: background 0.3s;
  }
  .tab-btn {
    padding: 8px 20px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    color: var(--text-sub);
    cursor: pointer;
    border: none;
    background: none;
    transition: all 0.2s;
    font-family: 'DM Sans', sans-serif;
  }
  .tab-btn.active { background: linear-gradient(135deg, var(--gold-dk), var(--gold)); color: #fff; }
  .tab-panel { display: none; }
  .tab-panel.active { display: block; }

  /* Table */
  .table-wrap {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    margin-bottom: 32px;
    transition: background 0.3s;
  }
  table {
    width: 100%;
    border-collapse: collapse;
  }
  th {
    background: var(--surface2);
    padding: 13px 16px;
    text-align: left;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--text-sub);
    border-bottom: 1px solid var(--border);
    transition: background 0.3s;
  }
  td {
    padding: 14px 16px;
    font-size: 13px;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
    color: var(--text);
  }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: rgba(200,150,62,0.03); }
  .badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 100px;
    font-size: 11px;
    font-weight: 600;
    text-transform: capitalize;
  }
  .badge-seminar    { background: rgba(200,150,62,0.15); color: var(--gold-lt); }
  .badge-workshop   { background: rgba(45,212,191,0.12); color: var(--teal); }
  .badge-lomba      { background: rgba(167,139,250,0.12); color: var(--purple); }
  .badge-webinar    { background: rgba(34,197,94,0.12); color: var(--green); }
  .badge-conference { background: rgba(240,165,0,0.12); color: var(--amber); }
  .badge-bootcamp   { background: rgba(249,115,22,0.12); color: #FB923C; }
  .actions { display: flex; gap: 6px; }

  /* Modal */
  .modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(4px);
    z-index: 200;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 24px;
  }
  .modal-overlay.open { display: flex; }
  .modal {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    width: 100%;
    max-width: 540px;
    max-height: 90vh;
    overflow-y: auto;
    padding: 28px;
    animation: modalIn 0.3s cubic-bezier(0.34,1.56,0.64,1);
    transition: background 0.3s;
  }
  @keyframes modalIn {
    from { opacity: 0; transform: scale(0.92) translateY(20px); }
    to   { opacity: 1; transform: scale(1) translateY(0); }
  }
  .modal-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 22px;
  }
  .modal-head h3 {
    font-family: 'Syne', sans-serif;
    font-size: 18px;
    font-weight: 700;
  }
  .close-btn {
    background: var(--surface);
    border: 1px solid var(--border);
    color: var(--text-sub);
    width: 32px; height: 32px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.2s;
  }
  .close-btn:hover { color: var(--text); background: var(--surface2); }
  .form-group { margin-bottom: 16px; }
  .form-group label { display: block; font-size: 12px; color: var(--text-sub); margin-bottom: 7px; font-weight: 500; }
  .form-group input, .form-group textarea, .form-group select {
    width: 100%;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    padding: 10px 14px;
    outline: none;
    transition: background 0.3s, border-color 0.2s;
  }
  .form-group input:focus, .form-group textarea:focus, .form-group select:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(200,150,62,0.15);
  }
  .form-group textarea { resize: vertical; min-height: 80px; }
  .form-group select option { background: var(--bg2); }
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 8px; }

  @media (max-width: 1200px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
  @media (max-width: 768px) {
    .form-row { grid-template-columns: 1fr; }
    .stats-grid { grid-template-columns: 1fr; }
  }
</style>
@endpush

@section('content')
@php
  $currentUser = Auth::user();
@endphp

<div class="topbar">
  <div class="page-title">
    <h1>Dashboard Admin</h1>
    <p>Selamat datang, {{ $currentUser->nama }} — Kelola semua event & user di sini.</p>
  </div>
  <button class="btn btn-gold" onclick="openModalTambah()">＋ Tambah Event</button>
</div>

<!-- Stats -->
<div class="stats-grid">
  <div class="stat-card c1">
    <div class="stat-icon">🗓</div>
    <div class="stat-num">{{ $totalEvents }}</div>
    <div class="stat-label">Total Event</div>
  </div>
  <div class="stat-card c2">
    <div class="stat-icon">👥</div>
    <div class="stat-num">{{ $totalUsers }}</div>
    <div class="stat-label">Total User</div>
  </div>
  <div class="stat-card c3">
    <div class="stat-icon">📋</div>
    <div class="stat-num">{{ $totalReg }}</div>
    <div class="stat-label">Total Registrasi</div>
  </div>
  <div class="stat-card c4">
    <div class="stat-icon">🚀</div>
    <div class="stat-num">{{ $eventAktif }}</div>
    <div class="stat-label">Event Mendatang</div>
  </div>
</div>

<!-- Tabs -->
<div class="tabs">
  <button class="tab-btn active" onclick="showTab('events')">🗓 Event ({{ $totalEvents }})</button>
  <button class="tab-btn" onclick="showTab('users')">👥 User ({{ $totalUsers }})</button>
</div>

<!-- Tab: Events -->
<div class="tab-panel active" id="tab-events">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Judul Event</th>
          <th>Kategori</th>
          <th>Tanggal</th>
          <th>Kuota</th>
          <th>Peserta</th>
          <th>Harga</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($events as $index => $ev)
        <tr>
          <td style="color:var(--text-sub)">{{ $index + 1 }}</td>
          <td>
            <strong>{{ $ev->judul }}</strong>
            <div style="font-size:11px;color:var(--text-sub);margin-top:2px">{{ $ev->lokasi }}</div>
          </td>
          <td><span class="badge badge-{{ $ev->kategori }}">{{ ucfirst($ev->kategori) }}</span></td>
          <td>{{ \Carbon\Carbon::parse($ev->tanggal)->format('d M Y') }}</td>
          <td>{{ $ev->kuota }}</td>
          <td>
            <span style="color:{{ $ev->peserta >= $ev->kuota ? 'var(--red)' : 'var(--green)' }}">
              {{ $ev->peserta }}/{{ $ev->kuota }}
            </span>
          </td>
          <td>{{ $ev->harga == 0 ? 'GRATIS' : 'Rp '.number_format($ev->harga, 0, ',', '.') }}</td>
          <td>
            <div class="actions">
              <button class="btn btn-ghost btn-sm" onclick='editEvent(@json($ev))'>✏ Edit</button>
              <form method="POST" action="/admin/event/{{ $ev->id }}" onsubmit="return confirm('Hapus event ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm" type="submit">🗑</button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="8" style="text-align:center;color:var(--text-sub);padding:40px;">Belum ada event.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Tab: Users -->
<div class="tab-panel" id="tab-users">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Event Diikuti</th>
          <th>Bergabung</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users as $index => $usr)
        <tr>
          <td style="color:var(--text-sub)">{{ $index + 1 }}</td>
          <td>
            <div style="display:flex;align-items:center;gap:10px">
              <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--gold-dk),var(--gold));display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;color:#fff;flex-shrink:0">
                {{ strtoupper(substr($usr->nama,0,1)) }}
              </div>
              {{ $usr->nama }}
            </div>
          </td>
          <td style="color:var(--text-sub)">{{ $usr->email }}</td>
          <td><span style="color:var(--teal);font-weight:600">{{ $usr->registrations_count }} event</span></td>
          <td style="font-size:12px;color:var(--text-sub)">{{ $usr->created_at->format('d M Y') }}</td>
          <td>
            @if($usr->id !== $currentUser->id)
            <form method="POST" action="/admin/user/{{ $usr->id }}" onsubmit="return confirm('Hapus user ini?')">
              @csrf
              @method('DELETE')
              <button class="btn btn-danger btn-sm" type="submit">🗑 Hapus</button>
            </form>
            @else
            <span style="font-size:11px;color:var(--text-sub)">Akun sendiri</span>
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" style="text-align:center;color:var(--text-sub);padding:40px;">Belum ada user.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- MODAL: Tambah Event -->
<!-- MODAL: Tambah / Edit Event -->
<div class="modal-overlay" id="modal-event">
  <div class="modal">
    <div class="modal-head">
      <h3 id="modal-title">Tambah Event</h3>
      <button class="close-btn" onclick="closeModal()">✕</button>
    </div>

    <form id="event-form" method="POST" action="/admin/event">
      @csrf
      <input type="hidden" name="_method" id="form-method" value="POST">

      <div class="form-group">
        <label>Judul Event *</label>
        <input type="text" name="judul" id="f-judul" placeholder="Contoh: AI Summit 2026" required>
      </div>
      <div class="form-group">
        <label>Deskripsi *</label>
        <textarea name="deskripsi" id="f-deskripsi" placeholder="Jelaskan tentang event ini..." required></textarea>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Kategori</label>
          <select name="kategori" id="f-kategori">
            <option value="seminar">Seminar</option>
            <option value="workshop">Workshop</option>
            <option value="lomba">Lomba / Hackathon</option>
            <option value="webinar">Webinar</option>
            <option value="conference">Conference</option>
            <option value="bootcamp">Bootcamp</option>
          </select>
        </div>
        <div class="form-group">
          <label>Status</label>
          <select name="status" id="f-status">
            <option value="published">Published</option>
            <option value="draft">Draft</option>
            <option value="closed">Closed</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Tanggal *</label>
          <input type="date" name="tanggal" id="f-tanggal" required>
        </div>
        <div class="form-group">
          <label>Waktu</label>
          <input type="time" name="waktu" id="f-waktu" value="09:00">
        </div>
      </div>
      <div class="form-group">
        <label>Lokasi / Platform *</label>
        <input type="text" name="lokasi" id="f-lokasi" placeholder="Contoh: Jakarta Convention Center" required>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Kuota Peserta</label>
          <input type="number" name="kuota" id="f-kuota" value="100" min="1">
        </div>
        <div class="form-group">
          <label>Harga (Rp, 0 = Gratis)</label>
          <input type="number" name="harga" id="f-harga" value="0" min="0">
        </div>
      </div>
      <div class="form-group">
        <label>Gambar (URL poster)</label>
        <input type="text" name="gambar" id="f-gambar" placeholder="https://example.com/poster.jpg">
      </div>

      <div class="form-actions">
        <button type="button" class="btn btn-ghost" onclick="closeModal()">Batal</button>
        <button type="submit" class="btn btn-gold">Simpan Event</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Tab switching
  function showTab(name) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    event.currentTarget.classList.add('active');
  }
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const name = this.textContent.includes('Event') ? 'events' : 'users';
      showTab(name);
    });
  });

  // Auto close flash
  setTimeout(() => {
    const f = document.querySelector('.flash');
    if (f) { f.style.opacity='0'; f.style.transition='opacity 0.5s'; setTimeout(()=>f.remove(),500); }
  }, 3500);

  function openModalTambah() {
    document.getElementById('modal-title').textContent = 'Tambah Event';
    document.getElementById('event-form').action = '/admin/event';
    document.getElementById('form-method').value = 'POST';
    document.getElementById('event-form').reset();
    document.getElementById('modal-event').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function editEvent(ev) {
    document.getElementById('modal-title').textContent = 'Edit Event';
    document.getElementById('event-form').action = '/admin/event/' + ev.id;
    document.getElementById('form-method').value = 'PUT';
    
    document.getElementById('f-judul').value = ev.judul;
    document.getElementById('f-deskripsi').value = ev.deskripsi;
    document.getElementById('f-kategori').value = ev.kategori;
    document.getElementById('f-status').value = ev.status;
    document.getElementById('f-tanggal').value = ev.tanggal;
    document.getElementById('f-waktu').value = ev.waktu ? ev.waktu.substring(0,5) : '09:00';
    document.getElementById('f-lokasi').value = ev.lokasi;
    document.getElementById('f-kuota').value = ev.kuota;
    document.getElementById('f-harga').value = ev.harga;
    document.getElementById('f-gambar').value = ev.gambar || '';
    
    document.getElementById('modal-event').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('modal-event').classList.remove('open');
    document.body.style.overflow = '';
}

// Tutup modal jika klik di luar
document.getElementById('modal-event').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
@endpush
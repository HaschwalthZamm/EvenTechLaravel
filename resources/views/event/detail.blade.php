@extends('layouts.app')

@section('title', $ev->judul . ' — EvenTech')

@push('styles')
<style>
  .back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--text-sub);
    font-size: 13px;
    text-decoration: none;
    margin-bottom: 24px;
    transition: color 0.2s;
  }
  .back-link:hover { color: var(--text); }

  .detail-container {
    display: flex;
    gap: 32px;
    align-items: flex-start;
  }

  /* Kolom kiri: gambar poster */
  .detail-image-col {
    flex: 0 0 380px;
    position: sticky;
    top: 24px;
  }
  .detail-image-wrap {
    position: relative;
    width: 100%;
    padding-top: 125%; /* 4:5 */
    border-radius: var(--radius);
    overflow: hidden;
    background: #1e1e2f;
    border: 1px solid var(--border);
  }
  .detail-image-wrap img {
    position: absolute;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .detail-image-badge {
    position: absolute;
    top: 14px; left: 14px;
    background: rgba(0,0,0,0.55);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 100px;
    padding: 5px 12px;
    font-size: 12px; font-weight: 600;
    color: #fff; z-index: 2;
  }
  .detail-image-price {
    position: absolute;
    top: 14px; right: 14px;
    background: rgba(0,0,0,0.55);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 100px;
    padding: 5px 12px;
    font-size: 12px; font-weight: 700;
    z-index: 2;
  }
  .detail-image-price.gratis { color: #4ADE80; }
  .detail-image-price.bayar  { color: #FBBF24; }

  /* Kolom kanan: info */
  .detail-info-col {
    flex: 1;
    min-width: 0;
  }
  .detail-meta-chips {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 16px;
  }
  .meta-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 100px;
    background: var(--surface);
    border: 1px solid var(--border);
    font-size: 12px;
    color: var(--text-sub);
  }
  .detail-title {
    font-family: 'Syne', sans-serif;
    font-size: 26px;
    font-weight: 800;
    letter-spacing: -0.5px;
    margin-bottom: 16px;
    line-height: 1.2;
  }
  .detail-desc {
    font-size: 14px;
    line-height: 1.7;
    color: rgba(240,237,232,0.75);
    margin-bottom: 24px;
  }

  /* Card pendaftaran */
  .register-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 24px;
    margin-bottom: 24px;
    transition: background 0.3s;
  }
  .price-big {
    font-family: 'Syne', sans-serif;
    font-size: 28px;
    font-weight: 800;
    margin-bottom: 4px;
  }
  .price-big.gratis { color: var(--green); }
  .price-big.bayar  { color: var(--gold-lt); }
  .price-sub {
    font-size: 13px;
    color: var(--text-sub);
    margin-bottom: 18px;
  }
  .info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 9px 0;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
  }
  .info-row:last-of-type { border-bottom: none; }
  .info-row .lbl { color: var(--text-sub); }
  .info-row .val { font-weight: 600; text-align: right; }

  .kuota-bar-wrap { margin: 16px 0; }
  .kuota-bar-label { display: flex; justify-content: space-between; font-size: 11px; color: var(--text-sub); margin-bottom: 5px; }
  .kuota-bar { height: 5px; background: var(--surface2); border-radius: 3px; overflow: hidden; }
  .kuota-fill { height: 100%; border-radius: 3px; background: linear-gradient(90deg, var(--gold-dk), var(--gold)); transition: width 0.4s; }
  .kuota-fill.full { background: linear-gradient(90deg, var(--red), #FF8EA3); }

  .daftar-btn {
    display: block;
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, var(--gold-dk), var(--gold));
    color: #fff;
    border: none;
    border-radius: var(--radius-sm);
    font-family: 'Syne', sans-serif;
    font-size: 15px;
    font-weight: 700;
    text-align: center;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.25s;
    margin-top: 4px;
  }
  .daftar-btn:hover { opacity: 0.9; transform: translateY(-1px); }
  .daftar-btn.enrolled {
    background: rgba(34,197,94,0.12);
    color: var(--green);
    cursor: default;
    border: 1px solid rgba(34,197,94,0.25);
  }
  .daftar-btn.full {
    background: rgba(255,85,114,0.1);
    color: var(--red);
    cursor: default;
    border: 1px solid rgba(255,85,114,0.2);
  }
  .daftar-btn.admin-btn {
    background: var(--surface2);
    color: var(--text);
    border: 1px solid var(--border);
  }
  .daftar-btn.admin-btn:hover { border-color: var(--gold); }

  /* Daftar peserta */
  .peserta-box {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    transition: background 0.3s;
  }
  .peserta-box .head {
    padding: 14px 20px;
    border-bottom: 1px solid var(--border);
    font-family: 'Syne',sans-serif;
    font-weight: 700;
    font-size: 14px;
  }
  .peserta-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 20px;
    border-bottom: 1px solid var(--border);
    font-size: 12px;
  }
  .peserta-item:last-child { border-bottom: none; }
  .p-avatar {
    width: 30px; height: 30px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold-dk), var(--gold));
    display: flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 12px; color: #fff; flex-shrink: 0;
  }
  .p-email { font-size: 11px; color: var(--text-sub); }

  .empty-state {
    text-align: center; padding: 80px 20px; color: var(--text-sub);
  }

  @media (max-width: 960px) {
    .detail-container { flex-direction: column; }
    .detail-image-col { flex: unset; width: 100%; position: static; }
    .detail-image-col .detail-image-wrap { max-width: 400px; margin: 0 auto; }
  }
</style>
@endpush

@section('content')
@php
function eventImageUrl($gambar, $kategori) {
    if (!empty($gambar)) {
        if (strpos($gambar, 'http') === 0) return $gambar;
        return asset('uploads/events/' . $gambar);
    }
    $colors = [
        'seminar'   => '1E5FA0',
        'workshop'  => 'C8813A',
        'lomba'     => '7C3AED',
        'webinar'   => '2E7D55',
        'conference'=> 'B45309',
        'bootcamp'  => 'DC2626'
    ];
    $hex = $colors[$kategori] ?? '6B7280';
    return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='500' viewBox='0 0 400 500'%3E%3Crect width='400' height='500' fill='%23{$hex}'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='rgba(255,255,255,0.15)' font-size='28' font-family='sans-serif'%3E".urlencode(strtoupper($kategori))."%3C/text%3E%3C/svg%3E";
}

$pct    = $ev->kuota > 0 ? round($ev->peserta / $ev->kuota * 100) : 0;
$isFull = $ev->peserta >= $ev->kuota;
$isDaft = $ev->sudahDaftar ?? false;
$userRole = Auth::check() ? Auth::user()->role : 'guest';
$imgUrl = eventImageUrl($ev->gambar, $ev->kategori);
@endphp

<a href="/" class="back-link">← Kembali ke Daftar Event</a>

@if($ev->status !== 'published')
  <div class="empty-state">
    <div style="font-size:56px;margin-bottom:16px;">🚧</div>
    <h3 style="font-family:'Syne',sans-serif;font-size:20px;color:var(--text);margin-bottom:8px;">Event Tidak Tersedia</h3>
    <p>Event ini sedang tidak dipublikasikan.</p>
    <a href="/" class="card-btn primary" style="width:auto;display:inline-block;margin-top:16px;">Kembali ke Event →</a>
  </div>
@else
<div class="detail-container">
  <!-- Kolom Kiri: Gambar -->
  <div class="detail-image-col">
    <div class="detail-image-wrap">
      <img src="{{ $imgUrl }}" alt="{{ $ev->judul }}" loading="lazy">
      <span class="detail-image-badge">{{ ucfirst($ev->kategori) }}</span>
      <span class="detail-image-price {{ $ev->harga == 0 ? 'gratis' : 'bayar' }}">
        {{ $ev->harga == 0 ? 'GRATIS' : 'Rp '.number_format($ev->harga, 0, ',', '.') }}
      </span>
    </div>
  </div>

  <!-- Kolom Kanan: Info -->
  <div class="detail-info-col">
    <div class="detail-meta-chips">
      <span class="meta-chip">📅 {{ \Carbon\Carbon::parse($ev->tanggal)->format('d M Y') }}</span>
      <span class="meta-chip">⏰ {{ substr($ev->waktu, 0, 5) }} WIB</span>
      <span class="meta-chip">📍 {{ $ev->lokasi }}</span>
    </div>

    <h1 class="detail-title">{{ $ev->judul }}</h1>
    <div class="detail-desc">{!! nl2br(e($ev->deskripsi)) !!}</div>

    <!-- Card Pendaftaran -->
    <div class="register-card">
      <div class="price-big {{ $ev->harga == 0 ? 'gratis' : 'bayar' }}">
        {{ $ev->harga == 0 ? 'GRATIS' : 'Rp '.number_format($ev->harga, 0, ',', '.') }}
      </div>
      <div class="price-sub">{{ $ev->harga == 0 ? 'Event ini gratis untuk semua' : 'Biaya pendaftaran' }}</div>

      <div class="info-row">
        <span class="lbl">Tanggal</span>
        <span class="val">{{ \Carbon\Carbon::parse($ev->tanggal)->format('d M Y') }}</span>
      </div>
      <div class="info-row">
        <span class="lbl">Waktu</span>
        <span class="val">{{ substr($ev->waktu, 0, 5) }} WIB</span>
      </div>
      <div class="info-row">
        <span class="lbl">Lokasi</span>
        <span class="val">{{ $ev->lokasi }}</span>
      </div>
      <div class="info-row">
        <span class="lbl">Kategori</span>
        <span class="val">{{ ucfirst($ev->kategori) }}</span>
      </div>

      <div class="kuota-bar-wrap">
        <div class="kuota-bar-label">
          <span>Kuota terisi</span>
          <span>{{ $ev->peserta }}/{{ $ev->kuota }} peserta ({{ $pct }}%)</span>
        </div>
        <div class="kuota-bar">
          <div class="kuota-fill {{ $isFull ? 'full' : '' }}" style="width:{{ min($pct,100) }}%"></div>
        </div>
      </div>

      {{-- Tombol Aksi --}}
      @if($userRole === 'admin')
        <a href="/admin/dashboard_admin" class="daftar-btn admin-btn">⚙️ Kelola di Dashboard Admin</a>
      @elseif(!Auth::check())
        <a href="/login" class="daftar-btn">Login untuk Mendaftar</a>
      @elseif($isDaft)
        <span class="daftar-btn enrolled">✓ Kamu Sudah Terdaftar</span>
      @elseif($isFull)
        <span class="daftar-btn full">Kuota Penuh</span>
      @else
        <form method="POST" action="/daftar">
          @csrf
          <input type="hidden" name="event_id" value="{{ $ev->id }}">
          <button type="submit" class="daftar-btn">Daftar Sekarang →</button>
        </form>
      @endif
    </div>

    {{-- Daftar Peserta (Admin Only) --}}
    @if(Auth::check() && Auth::user()->isAdmin())
      @if(isset($pesertaList) && $pesertaList->count() > 0)
      <div class="peserta-box">
        <div class="head">👥 Peserta Terdaftar ({{ $ev->peserta }})</div>
        @foreach($pesertaList as $p)
        <div class="peserta-item">
          <div class="p-avatar">{{ strtoupper(substr($p->user->nama, 0, 1)) }}</div>
          <div>
            <div>{{ $p->user->nama }}</div>
            <div class="p-email">{{ $p->user->email }}</div>
          </div>
          <div style="margin-left:auto;font-size:11px;color:var(--text-sub)">
            {{ $p->registered_at->format('d M Y') }}
          </div>
        </div>
        @endforeach
      </div>
      @else
      <div class="peserta-box">
        <div class="head">👥 Peserta Terdaftar</div>
        <div style="padding:20px;text-align:center;color:var(--text-sub);font-size:13px;">Belum ada peserta.</div>
      </div>
      @endif
    @endif
  </div>
</div>
@endif
@endsection
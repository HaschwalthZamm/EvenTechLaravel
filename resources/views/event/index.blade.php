@extends('layouts.app')

@section('title', 'Event — EvenTech')

@section('content')
@php
$userRole = Auth::check() ? Auth::user()->role : 'guest';
$userId   = Auth::id();
$kategoriList = ['seminar','workshop','lomba','webinar','conference','bootcamp'];
$currentKategori = request('kategori', '');
$currentSearch   = request('search', '');
$currentFilter   = request('filter', '');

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
@endphp

<!-- Hero Banner -->
<div class="hero-banner">
  <div class="inner">
    <div class="hero-tag">✨ {{ $currentFilter === 'my' ? 'Event Favoritmu' : 'Explore Events' }}</div>
    <h1>{{ $currentFilter === 'my' ? 'Event yang Kamu Ikuti' : 'Temukan Event IT Terbaik untukmu' }}</h1>
    <p>{{ $currentFilter === 'my' ? 'Berikut daftar event yang sudah kamu daftarkan.' : 'Seminar, workshop, hackathon, hingga webinar — semuanya ada di sini.' }}</p>
  </div>
</div>

<!-- Filter Bar -->
@if($currentFilter !== 'my')
<form method="GET" class="filter-row">
  <div class="search-wrap">
    <span class="ico">🔍</span>
    <input type="text" name="search" placeholder="Cari event..." value="{{ $currentSearch }}">
  </div>
  <div class="filter-chips">
    <a class="chip {{ !$currentKategori ? 'active' : '' }}" href="/{{ $currentSearch ? '?search='.$currentSearch : '' }}">Semua</a>
    @foreach($kategoriList as $k)
    <a class="chip {{ $currentKategori === $k ? 'active' : '' }}" href="?kategori={{ $k }}{{ $currentSearch ? '&search='.$currentSearch : '' }}">{{ ucfirst($k) }}</a>
    @endforeach
  </div>
  <button type="submit" style="display:none"></button>
</form>
@endif

<!-- Section Title -->
<div class="section-title" style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;margin-bottom:20px;">
  @if($currentFilter === 'my')
    {{ $events->count() }} Event yang Kamu Ikuti
  @else
    {{ $events->count() }} Event Ditemukan {{ $currentKategori ? '— <span style="color:var(--gold)">'.ucfirst($currentKategori).'</span>' : '' }}
  @endif
</div>

<!-- Events Grid -->
@if($events->count() === 0)
  <div class="empty-state" style="text-align:center;padding:80px 20px;color:var(--text-sub);">
    <div class="ico" style="font-size:56px;margin-bottom:16px;">🎟️</div>
    <h3 style="font-family:'Syne',sans-serif;font-size:20px;color:var(--text);margin-bottom:8px;">Belum ada event</h3>
    <p>Cari event menarik dan daftar sekarang!</p>
    <a href="/" class="card-btn primary" style="width:auto;display:inline-block;margin-top:16px;">Lihat Semua Event →</a>
  </div>
@else
<div class="events-grid">
  @foreach($events as $ev)
  @php
    $pct = $ev->kuota > 0 ? round($ev->peserta / $ev->kuota * 100) : 0;
    $isFull = $ev->peserta >= $ev->kuota;
    $isDaftar = $userId && $ev->sudahDaftar;
    $imgUrl = eventImageUrl($ev->gambar, $ev->kategori);
  @endphp
  <div class="event-card">
    <div class="card-img-wrap">
      <img src="{{ $imgUrl }}" alt="{{ $ev->judul }}" loading="lazy">
      <span class="card-badge">{{ ucfirst($ev->kategori) }}</span>
      <span class="card-price-tag {{ $ev->harga == 0 ? 'gratis' : 'bayar' }}">
        {{ $ev->harga == 0 ? 'GRATIS' : 'Rp '.number_format($ev->harga, 0, ',', '.') }}
      </span>
    </div>
    <div class="card-body">
      <div class="card-title">{{ $ev->judul }}</div>
      <div class="card-meta">
        <span>📅 {{ \Carbon\Carbon::parse($ev->tanggal)->format('d M Y') }}</span>
        <span>📍 {{ Str::limit($ev->lokasi, 25) }}</span>
        <span>👥 {{ $ev->peserta }}/{{ $ev->kuota }}</span>
      </div>
      <div class="kuota-wrap">
        <div class="kuota-label"><span>Kuota terisi</span><span>{{ $pct }}%</span></div>
        <div class="kuota-bar"><div class="kuota-fill {{ $isFull ? 'full' : '' }}" style="width:{{ min($pct,100) }}%"></div></div>
      </div>
      <div class="card-actions">
        <a href="/event/{{ $ev->id }}" class="card-btn detail">Detail</a>
        @if($userRole === 'admin')
          <a href="/admin/dashboard_admin" class="card-btn detail">⚙️ Kelola</a>
        @elseif($isDaftar)
          <span class="card-btn enrolled">✓ Terdaftar</span>
        @elseif($isFull)
          <span class="card-btn full">Kuota Penuh</span>
        @elseif(!$userId)
          <a href="/login" class="card-btn primary">Daftar</a>
        @else
          <form method="POST" action="/daftar" style="flex:1" onsubmit="return confirm('Daftar event ini?')">
            @csrf
            <input type="hidden" name="event_id" value="{{ $ev->id }}">
            <button type="submit" class="card-btn primary" style="width:100%">Daftar</button>
          </form>
        @endif
      </div>
    </div>
  </div>
  @endforeach
</div>
@endif
@endsection
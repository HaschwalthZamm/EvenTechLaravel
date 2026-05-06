<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'kategori',
        'tanggal',
        'waktu',
        'lokasi',
        'kuota',
        'harga',
        'gambar',
        'status',
        'created_by',
    ];

    // Relasi: pembuat event (admin)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi: semua pendaftaran
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    // Relasi: pendaftaran yang masih aktif
    public function pesertaAktif()
    {
        return $this->hasMany(Registration::class)->where('status', 'Terdaftar');
    }

    // Hitung jumlah peserta
    public function jumlahPeserta(): int
    {
        return $this->pesertaAktif()->count();
    }

    // Cek kuota penuh
    public function isFull(): bool
    {
        return $this->jumlahPeserta() >= $this->kuota;
    }

    // Cek apakah user sudah terdaftar
    public function sudahDaftar($userId): bool
    {
        return $this->registrations()
            ->where('user_id', $userId)
            ->where('status', 'Terdaftar')
            ->exists();
    }
}
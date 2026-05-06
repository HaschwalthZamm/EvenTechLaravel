<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\User;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        // Proteksi manual: hanya admin
        if (Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $totalEvents  = Event::count();
        $totalUsers   = User::where('role', 'user')->count();
        $totalReg     = Registration::count();
        $eventAktif   = Event::where('tanggal', '>=', now())->count();

        $events = Event::withCount(['pesertaAktif as peserta'])->orderBy('tanggal', 'desc')->get();
        $users  = User::where('role', 'user')->withCount('registrations')->orderBy('created_at', 'desc')->get();

        return view('admin.dashboard', compact('totalEvents', 'totalUsers', 'totalReg', 'eventAktif', 'events', 'users'));
    }

    public function storeEvent(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        Event::create($request->only([
            'judul','deskripsi','kategori','tanggal','waktu','lokasi','kuota','harga','gambar','status'
        ]) + ['created_by' => Auth::id()]);

        return back()->with('success', 'Event berhasil ditambahkan!');
    }

    public function updateEvent(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $ev = Event::findOrFail($id);
        $ev->update($request->only([
            'judul','deskripsi','kategori','tanggal','waktu','lokasi','kuota','harga','gambar','status'
        ]));

        return back()->with('success', 'Event berhasil diperbarui!');
    }

    public function deleteEvent($id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        Event::destroy($id);
        return back()->with('success', 'Event berhasil dihapus.');
    }

    public function deleteUser($id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        if ($id == Auth::id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        User::destroy($id);
        return back()->with('success', 'User berhasil dihapus.');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::where('status', 'published')->withCount(['pesertaAktif as peserta']);

        if ($search = $request->search) {
            $query->where('judul', 'like', "%{$search}%");
        }
        if ($kategori = $request->kategori) {
            $query->where('kategori', $kategori);
        }
        if ($request->filter === 'my' && Auth::check()) {
            $query->whereHas('registrations', fn($q) => $q->where('user_id', Auth::id())->where('status', 'Terdaftar'));
        }

        $events = $query->orderBy('tanggal')->get();

        foreach ($events as $ev) {
            $ev->sudahDaftar = Auth::check() && $ev->sudahDaftar(Auth::id());
        }

        return view('event.index', compact('events'));
    }

    public function detail($id)
    {
        $ev = Event::withCount(['pesertaAktif as peserta'])->findOrFail($id);
        $ev->sudahDaftar = Auth::check() && $ev->sudahDaftar(Auth::id());

        $pesertaList = [];
        if (Auth::check() && Auth::user()->isAdmin()) {
            $pesertaList = Registration::where('event_id', $id)
                ->where('status', 'Terdaftar')
                ->with('user')
                ->get();
        }

        return view('event.detail', compact('ev', 'pesertaList'));
    }

    public function daftar(Request $request)
    {
        $request->validate(['event_id' => 'required|exists:events,id']);
        $ev = Event::findOrFail($request->event_id);

        if ($ev->sudahDaftar(Auth::id())) {
            return back()->with('error', 'Kamu sudah terdaftar di event ini!');
        }
        if ($ev->isFull()) {
            return back()->with('error', 'Kuota event sudah penuh.');
        }

        Registration::create([
            'user_id'  => Auth::id(),
            'event_id' => $ev->id,
            'status'   => 'Terdaftar',
        ]);

        return redirect('/')->with('success', 'Berhasil mendaftar! 🎉');
    }
}
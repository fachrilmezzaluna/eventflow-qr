<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Menampilkan semua daftar acara (plus menghitung jumlah tiket yang sudah terjual)
    public function index()
    {
        $events = Event::withCount('tickets')->latest()->get();
        return view('events.index', compact('events'));
    }

    // Menampilkan halaman form untuk membuat acara baru
    public function create()
    {
        return view('events.create');
    }

    // Menyimpan data acara baru dari form ke database
    public function store(Request $request)
    {
        // Validasi input: pastikan data yang dikirim user lengkap & sesuai aturan
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'event_date' => 'required|date',
            'quota' => 'required|integer|min:1',
        ]);

        Event::create($validated);

        return redirect()->route('events.index')
            ->with('success', 'Acara berhasil dibuat!');
    }

    // Menampilkan detail satu acara & daftar pesertanya
    public function show(Event $event)
    {
        // Load daftar tiket untuk acara ini
        $event->load('tickets');
        $checkedInCount = $event->tickets->where('is_checked_in', true)->count();

        return view('events.show', compact('event', 'checkedInCount'));
    }
}
@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <a href="{{ route('events.index') }}" class="text-sm text-indigo-600 hover:underline">← Kembali ke Daftar Acara</a>
    </div>

    {{-- Header Acara --}}
    <div class="bg-white p-6 rounded-lg shadow mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold">{{ $event->title }}</h1>
            <p class="text-gray-500 text-sm mt-1">
                📍 {{ $event->location }} | 📅 {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y, H:i') }}
            </p>
            <p class="text-gray-600 mt-2">{{ $event->description }}</p>
        </div>
        <div class="bg-indigo-50 p-4 rounded-lg text-center min-w-[160px]">
            <p class="text-xs text-indigo-600 font-semibold uppercase">Sudah Check-in</p>
            <p class="text-3xl font-bold text-indigo-700">
                <span id="checked-in-count">{{ $checkedInCount }}</span> / {{ $event->tickets->count() }}
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Form Tambah Peserta / Generate Tiket --}}
        <div class="bg-white p-6 rounded-lg shadow h-fit">
            <h2 class="text-lg font-bold mb-4">Daftarkan Peserta</h2>
            <form action="{{ route('tickets.store', $event->id) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                    <input type="text" name="attendee_name" required class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="attendee_email" required class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg font-semibold text-sm hover:bg-indigo-700">
                    Generate Tiket
                </button>
            </form>
        </div>

        {{-- Tabel Daftar Tiket --}}
        <div class="md:col-span-2 bg-white p-6 rounded-lg shadow overflow-x-auto">
            <h2 class="text-lg font-bold mb-4">Daftar Tiket Peserta ({{ $event->tickets->count() }} / {{ $event->quota }})</h2>
            
            @if($event->tickets->isEmpty())
                <p class="text-gray-500 text-sm">Belum ada peserta terdaftar.</p>
            @else
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 border-b">
                        <tr>
                            <th class="py-2 px-3">Kode Tiket</th>
                            <th class="py-2 px-3">Peserta</th>
                            <th class="py-2 px-3">Status</th>
                            <th class="py-2 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($event->tickets as $ticket)
                            <tr>
                                <td class="py-3 px-3 font-mono font-semibold text-indigo-700">{{ $ticket->ticket_code }}</td>
                                <td class="py-3 px-3">
                                    <div class="font-medium">{{ $ticket->attendee_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $ticket->attendee_email }}</div>
                                </td>
                                <td class="py-3 px-3">
                                    @if($ticket->is_checked_in)
                                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-semibold">Hadir</span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs font-semibold">Belum</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <a href="{{ route('tickets.download', $ticket->id) }}" class="text-indigo-600 font-semibold hover:underline">
                                        Download PDF
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection
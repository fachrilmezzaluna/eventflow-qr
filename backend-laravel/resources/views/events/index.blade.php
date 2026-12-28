@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Daftar Acara</h1>

    @if($events->isEmpty())
        <div class="bg-white p-8 rounded-lg shadow text-center text-gray-500">
            Belum ada acara yang dibuat. Klik <strong>+ Buat Acara</strong> di kanan atas untuk memulai!
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($events as $event)
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
                    <h2 class="text-xl font-bold text-indigo-700">{{ $event->title }}</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        📍 {{ $event->location }} | 📅 {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y, H:i') }}
                    </p>
                    <p class="text-gray-600 mt-3 line-clamp-2">{{ $event->description }}</p>

                    <div class="mt-4 pt-4 border-t flex justify-between items-center">
                        <span class="text-sm font-medium bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full">
                            Tiket Terjual: {{ $event->tickets_count }} / {{ $event->quota }}
                        </span>
                        <a href="{{ route('events.show', $event->id) }}" class="text-indigo-600 font-semibold hover:underline">
                            Kelola Acara →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('events.index') }}" class="text-indigo-600 hover:underline text-sm font-medium">
            ← Kembali ke Daftar Acara
        </a>
        <h1 class="text-2xl font-bold text-gray-800">QR Scanner Check-In</h1>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <p class="text-sm text-gray-500 mb-4 text-center">
            Arahkan kamera ke QR Code pada e-ticket peserta untuk melakukan check-in otomatis.
        </p>

        <!-- Area Kamera Scanner -->
        <div id="reader" class="w-full rounded-lg overflow-hidden border border-gray-200"></div>

        <!-- Hasil Scan / Notifikasi -->
        <div id="scan-result" class="mt-5 hidden p-4 rounded-lg text-center font-medium"></div>
    </div>
</div>

<!-- Library html5-qrcode via CDN -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    const resultBox = document.getElementById('scan-result');
    let isProcessing = false;

    function showResult(status, title, message) {
        resultBox.classList.remove('hidden', 'bg-green-100', 'text-green-800', 'bg-red-100', 'text-red-800', 'bg-blue-100', 'text-blue-800');

        if (status === 'success') {
            resultBox.classList.add('bg-green-100', 'text-green-800');
        } else if (status === 'error') {
            resultBox.classList.add('bg-red-100', 'text-red-800');
        } else {
            resultBox.classList.add('bg-blue-100', 'text-blue-800');
        }

        resultBox.innerHTML = `<div class="text-lg font-bold">${title}</div><div class="text-sm mt-1">${message}</div>`;
    }

    async function onScanSuccess(decodedText) {
        // Cegah request dobel dalam jeda 2.5 detik saat QR masih di depan kamera
        if (isProcessing) return;
        isProcessing = true;

        showResult('loading', 'Memproses...', `Mengecek tiket: ${decodedText}`);

        try {
            const response = await fetch('{{ url("/tickets/check-in") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ ticket_code: decodedText })
            });

            const data = await response.json();

            if (response.ok && data.status === 'success') {
                showResult(
                    'success',
                    '✅ Check-In Berhasil!',
                    `${data.data.attendee_name} (${decodedText}) — ${data.data.event.title}`
                );
            } else {
                showResult('error', '❌ Gagal Check-In', data.message || 'Tiket tidak valid.');
            }
        } catch (err) {
            showResult('error', '⚠️ Error Koneksi', 'Tidak dapat terhubung ke server Laravel.');
        }

        // Beri jeda 2.5 detik sebelum menerima scan berikutnya
        setTimeout(() => {
            isProcessing = false;
        }, 2500);
    }

    const html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { fps: 10, qrbox: { width: 250, height: 250 } },
        /* verbose= */ false
    );

    html5QrcodeScanner.render(onScanSuccess);
</script>
@endsection
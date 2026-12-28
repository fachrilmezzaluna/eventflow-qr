<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ticket {{ $ticket->ticket_code }}</title>
    <style>
        body { font-family: sans-serif; color: #333; padding: 20px; }
        .card { border: 2px solid #4f46e5; border-radius: 10px; padding: 24px; max-width: 500px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 1px dashed #ccc; padding-bottom: 16px; margin-bottom: 16px; }
        .title { font-size: 22px; font-weight: bold; color: #4f46e5; margin: 0; }
        .subtitle { font-size: 13px; color: #666; margin-top: 4px; }
        .info { margin-bottom: 16px; font-size: 14px; line-height: 1.6; }
        .qr-box { text-align: center; margin-top: 20px; }
        .code { font-family: monospace; font-size: 18px; font-weight: bold; margin-top: 8px; letter-spacing: 2px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <p class="title">{{ $ticket->event->title }}</p>
            <p class="subtitle">📍 {{ $ticket->event->location }} | 📅 {{ \Carbon\Carbon::parse($ticket->event->event_date)->format('d M Y, H:i') }}</p>
        </div>

        <div class="info">
            <strong>Nama Peserta:</strong> {{ $ticket->attendee_name }}<br>
            <strong>Email:</strong> {{ $ticket->attendee_email }}<br>
            <strong>Status:</strong> E-Ticket Resmi EventFlow QR
        </div>

        <div class="qr-box">
            <img src="data:image/svg+xml;base64,{{ $qrCode }}" alt="QR Code" width="180" height="180">
            <div class="code">{{ $ticket->ticket_code }}</div>
        </div>
    </div>
</body>
</html>
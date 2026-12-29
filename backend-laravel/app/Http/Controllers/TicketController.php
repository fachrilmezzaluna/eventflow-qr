<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Redis;
use Exception;

class TicketController extends Controller
{
    // Dependency Injection: Laravel otomatis menyiapkan objek TicketService
    public function __construct(
        protected TicketService $ticketService
    ) {}

    // Proses pendaftaran peserta & pembuatan tiket
    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'attendee_name' => 'required|string|max:255',
            'attendee_email' => 'required|email|max:255',
        ]);

        try {
            // Serahkan logika pembuatan tiket ke TicketService
            $ticket = $this->ticketService->createTicket(
                $event,
                $validated['attendee_name'],
                $validated['attendee_email']
            );

            return redirect()->route('events.show', $event->id)
                ->with('success', "Tiket berhasil dibuat! Kode: {$ticket->ticket_code}");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // Generate & download tiket PDF berisi QR Code SVG
    public function downloadPdf(Ticket $ticket)
    {
        // Buat QR Code dalam format SVG (tajam & tidak butuh ext-gd)
        $qrCode = base64_encode(
            QrCode::format('svg')
                ->size(200)
                ->generate($ticket->ticket_code)
        );

        $pdf = Pdf::loadView('tickets.pdf', compact('ticket', 'qrCode'));

        return $pdf->download("ticket-{$ticket->ticket_code}.pdf");
    }

    // Endpoint untuk validasi Check-in saat QR Code di-scan panitia
    public function checkIn(Request $request)
    {
        $request->validate([
            'ticket_code' => 'required|string',
        ]);

        try {
            $ticket = $this->ticketService->checkIn($request->ticket_code);

            // (Nanti di tahap berikutnya kita tambahkan publish ke Redis di sini!)
            // Teriak ke Redis channel 'ticket-checked-in' agar didengar oleh Node.js!
            Redis::publish('ticket-checked-in', json_encode([
                'event_id' => $ticket->event_id,
                'ticket_id' => $ticket->id,
                'ticket_code' => $ticket->ticket_code,
                'attendee_name' => $ticket->attendee_name,
                'checked_in_at' => $ticket->checked_in_at->format('H:i:s'),
            ]));
            return response()->json([
                'status' => 'success',
                'message' => 'Check-in berhasil!',
                'data' => $ticket->load('event'),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
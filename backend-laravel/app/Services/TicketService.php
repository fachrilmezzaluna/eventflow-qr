<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class TicketService
{
    public function createTicket(Event $event, string $name, string $email): Ticket
    {
        return DB::transaction(function () use ($event, $name, $email) {
            $soldTickets = $event->tickets()->count();

            if ($soldTickets >= $event->quota) {
                throw new Exception('Maaf, kuota tiket untuk acara ini sudah penuh!');
            }

            $ticketCode = 'TKT-' . strtoupper(Str::random(8));

            return Ticket::create([
                'event_id' => $event->id,
                'attendee_name' => $name,
                'attendee_email' => $email,
                'ticket_code' => $ticketCode,
                'is_checked_in' => false,
            ]);
        });
    }

    public function checkIn(string $ticketCode): Ticket
    {
        return DB::transaction(function () use ($ticketCode) {
            $ticket = Ticket::where('ticket_code', $ticketCode)
                ->lockForUpdate()
                ->first();

            if (!$ticket) {
                throw new Exception('Tiket tidak ditemukan!');
            }

            if ($ticket->is_checked_in) {
                throw new Exception('Tiket ini sudah pernah digunakan untuk check-in!');
            }

            $ticket->update([
                'is_checked_in' => true,
                'checked_in_at' => now(),
            ]);

            return $ticket;
        });
    }
}
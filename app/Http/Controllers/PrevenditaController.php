<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class PrevenditaController extends Controller
{
    public function process(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        session(['checkout_data' => $validated]);

        return redirect()->route('checkout.riepilogo');
    }

    public function riepilogo(Request $request)
    {
        $checkoutData = session('checkout_data');
        if (!$checkoutData) {
            return redirect()->route('home');
        }

        $event = Event::findOrFail($checkoutData['event_id']);

        return view('checkout.riepilogo', compact('checkoutData', 'event'));
    }

    public function pay(Request $request)
    {
        $checkoutData = session('checkout_data');
        if (!$checkoutData) {
            return redirect()->route('home')->with('error', 'Sessione scaduta. Inserisci nuovamente i tuoi dati.');
        }

        $validated = $request->validate([
            'quantita_biglietti' => 'required|integer|min:1|max:10',
            'tipo_tariffa' => 'required|string|in:intero,club',
            'telefono' => 'required|string|max:50',
            'note' => 'nullable|string|max:500',
        ]);

        $event = Event::findOrFail($checkoutData['event_id']);
        $qty = intval($validated['quantita_biglietti']);

        // Capacity Control: Max 200 tickets total
        $currentTotal = Ticket::count();
        if (($currentTotal + $qty) > 200) {
            return redirect()->back()->with('error', 'Sold Out! Capienza massima raggiunta. Posti rimanenti: ' . max(0, 200 - $currentTotal));
        }

        $unitAmount = $event->price_cents;
        if ($validated['tipo_tariffa'] === 'club') {
            $unitAmount = 0; // Free for club card holders or discounted
        }

        $totalAmount = $unitAmount * $qty;

        for ($i = 0; $i < $qty; $i++) {
            $ticket = Ticket::create([
                'event_id' => $event->id,
                'name' => $checkoutData['name'] . ($qty > 1 ? ' (' . ($i + 1) . '/' . $qty . ')' : ''),
                'email' => $checkoutData['email'],
                'telefono' => $validated['telefono'],
                'note' => $validated['note'] ?? null,
                'tipo_tariffa' => $validated['tipo_tariffa'],
                'prezzo_totale' => $totalAmount,
                'stripe_session_id' => 'offline_' . Str::random(16),
                'ticket_code' => 'NC-PREN-' . strtoupper(Str::random(6)),
                'is_checked_in' => false,
                'status' => 'in_attesa',
            ]);

            try {
                Mail::to($ticket->email)->send(new \App\Mail\PrenotazioneInAttesaMail($ticket));
                Log::info('Reservation pending payment email dispatched to: ' . $ticket->email . ' with code ' . $ticket->ticket_code);
            } catch (\Exception $mailEx) {
                Log::error('Reservation mail dispatch error: ' . $mailEx->getMessage());
            }
        }

        session()->forget(['checkout_data']);
        return redirect()->route('checkout.success');
    }

    public function success(Request $request)
    {
        $event = Event::where('is_active', true)->first();
        return view('checkout.success', compact('event'));
    }

    public function checkIn($ticket_code)
    {
        $ticket = Ticket::with('event')->where('ticket_code', $ticket_code)->first();

        if (!$ticket) {
            return view('admin.tickets.checkin-result', [
                'status' => 'INVALID',
                'message' => 'ERRORE: CODICE NON VALIDO',
                'ticket' => null
            ]);
        }

        if ($ticket->is_checked_in) {
            return view('admin.tickets.checkin-result', [
                'status' => 'ALREADY_USED',
                'message' => 'ATTENZIONE: BIGLIETTO GIÀ UTILIZZATO',
                'ticket' => $ticket,
                'checkin_time' => $ticket->updated_at ? $ticket->updated_at->format('d/m/Y H:i:s') : null
            ]);
        }

        $ticket->is_checked_in = true;
        $ticket->save();

        return view('admin.tickets.checkin-result', [
            'status' => 'SUCCESS',
            'message' => 'INGRESSO VALIDO',
            'ticket' => $ticket,
            'checkin_time' => $ticket->updated_at->format('d/m/Y H:i:s')
        ]);
    }
}

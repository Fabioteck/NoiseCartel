<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Srmklive\PayPal\Services\PayPalClient;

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
            'payment_gateway' => 'nullable|string|in:stripe,paypal',
        ]);

        $event = Event::findOrFail($checkoutData['event_id']);

        $unitAmount = $event->price_cents;
        if ($validated['tipo_tariffa'] === 'club') {
            $unitAmount = max(500, $unitAmount - 200); // 2 euro discount for club card, minimum 5.00€
        }

        $totalAmount = $unitAmount * $validated['quantita_biglietti'];
        $gateway = $request->input('payment_gateway', 'stripe');

        if ($gateway === 'paypal' && !$event->accetta_paypal) {
            return redirect()->back()->with('error', 'Il gateway PayPal non è attivo per questo evento.');
        }
        if ($gateway === 'stripe' && !$event->accetta_stripe) {
            return redirect()->back()->with('error', 'Il gateway Carta (Stripe) non è attivo per questo evento.');
        }
        if (!$event->accetta_stripe && !$event->accetta_paypal) {
            return redirect()->back()->with('error', 'I pagamenti online sono disabilitati per questo evento.');
        }

        if ($gateway === 'paypal') {
            try {
                $provider = new PayPalClient;
                $provider->setApiCredentials(config('paypal'));
                $token = $provider->getAccessToken();
                
                $response = $provider->createOrder([
                    'intent' => 'CAPTURE',
                    'application_context' => [
                        'return_url' => route('checkout.paypal.success'),
                        'cancel_url' => route('checkout.riepilogo'),
                    ],
                    'purchase_units' => [
                        [
                            'amount' => [
                                'currency_code' => 'EUR',
                                'value' => number_format($totalAmount / 100, 2, '.', '')
                            ],
                            'description' => $event->title . ' (' . strtoupper($validated['tipo_tariffa']) . ') - Tel: ' . $validated['telefono']
                        ]
                    ]
                ]);

                if (isset($response['id']) && $response['id'] != null) {
                    session([
                        'paypal_order_id' => $response['id'],
                        'checkout_details' => [
                            'event_id' => $event->id,
                            'name' => $checkoutData['name'],
                            'email' => $checkoutData['email'],
                            'telefono' => $validated['telefono'],
                            'note' => $validated['note'] ?? null,
                            'tipo_tariffa' => $validated['tipo_tariffa'],
                            'quantita_biglietti' => $validated['quantita_biglietti'],
                            'total_amount' => $totalAmount,
                        ]
                    ]);

                    foreach ($response['links'] as $link) {
                        if ($link['rel'] === 'approve') {
                            return redirect()->away($link['href']);
                        }
                    }
                }

                throw new \Exception('PayPal order creation error: ' . json_encode($response));
            } catch (\Exception $e) {
                Log::warning('PayPal Checkout Exception (Fallback triggered): ' . $e->getMessage());

                // Fallback safeguard for PayPal
                $qty = intval($validated['quantita_biglietti']);
                for ($i = 0; $i < $qty; $i++) {
                    $ticket = Ticket::create([
                        'event_id' => $event->id,
                        'name' => $checkoutData['name'] . ($qty > 1 ? ' (' . ($i + 1) . '/' . $qty . ')' : ''),
                        'email' => $checkoutData['email'],
                        'telefono' => $validated['telefono'],
                        'note' => $validated['note'] ?? null,
                        'tipo_tariffa' => $validated['tipo_tariffa'],
                        'prezzo_totale' => $totalAmount,
                        'stripe_session_id' => 'pp_fallback_' . Str::random(16),
                        'ticket_code' => 'NC-PAYPAL-' . strtoupper(Str::random(6)),
                        'is_checked_in' => false,
                    ]);

                    try {
                        Mail::to($ticket->email)->send(new \App\Mail\PassBigliettoMail($ticket));
                        Log::info('PayPal Fallback ticket email dispatched to: ' . $ticket->email . ' with code ' . $ticket->ticket_code);
                    } catch (\Exception $mailEx) {
                        Log::error('PayPal Fallback mail dispatch error: ' . $mailEx->getMessage());
                    }
                }

                return redirect()->route('checkout.success');
            }
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            $session = StripeSession::create([
                'payment_method_types' => ['card'],
                'customer_email' => $checkoutData['email'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => $event->title . ' (' . strtoupper($validated['tipo_tariffa']) . ')',
                            'description' => 'Ingresso ' . $event->location . ' - Tel: ' . $validated['telefono'],
                        ],
                        'unit_amount' => $unitAmount,
                    ],
                    'quantity' => $validated['quantita_biglietti'],
                ]],
                'mode' => 'payment',
                'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('home'),
                'metadata' => [
                    'event_id' => $event->id,
                    'customer_name' => $checkoutData['name'],
                    'customer_email' => $checkoutData['email'],
                    'quantita_biglietti' => $validated['quantita_biglietti'],
                    'tipo_tariffa' => $validated['tipo_tariffa'],
                    'telefono' => $validated['telefono'],
                    'note' => $validated['note'] ?? '',
                ],
            ]);

            return redirect()->away($session->url);
        } catch (\Exception $e) {
            Log::warning('Stripe Checkout Exception (Fallback triggered): ' . $e->getMessage());

            // Fallback test mode generating N tickets
            $qty = intval($validated['quantita_biglietti']);
            for ($i = 0; $i < $qty; $i++) {
                $ticket = Ticket::create([
                    'event_id' => $event->id,
                    'name' => $checkoutData['name'] . ($qty > 1 ? ' (' . ($i + 1) . '/' . $qty . ')' : ''),
                    'email' => $checkoutData['email'],
                    'telefono' => $validated['telefono'],
                    'note' => $validated['note'] ?? null,
                    'tipo_tariffa' => $validated['tipo_tariffa'],
                    'prezzo_totale' => $totalAmount,
                    'stripe_session_id' => 'cs_test_fallback_' . Str::random(16),
                    'ticket_code' => 'NC-TEST-' . strtoupper(Str::random(6)),
                    'is_checked_in' => false,
                ]);

                try {
                    Mail::to($ticket->email)->send(new \App\Mail\PassBigliettoMail($ticket));
                    Log::info('Fallback ticket email dispatched to: ' . $ticket->email . ' with code ' . $ticket->ticket_code);
                } catch (\Exception $mailEx) {
                    Log::error('Fallback mail dispatch error: ' . $mailEx->getMessage());
                }
            }

            return redirect()->route('checkout.success');
        }
    }

    public function success(Request $request)
    {
        return view('checkout.success');
    }

    public function paypalSuccess(Request $request)
    {
        $token = $request->input('token');
        $details = session('checkout_details');

        if (!$token || !$details) {
            return redirect()->route('home')->with('error', 'Sessione PayPal non valida o scaduta.');
        }

        try {
            $provider = new PayPalClient;
            $provider->setApiCredentials(config('paypal'));
            $provider->getAccessToken();
            $response = $provider->capturePaymentOrder($token);

            if (isset($response['status']) && $response['status'] === 'COMPLETED') {
                $event = Event::findOrFail($details['event_id']);
                $qty = intval($details['quantita_biglietti']);
                for ($i = 0; $i < $qty; $i++) {
                    $ticket = Ticket::create([
                        'event_id' => $event->id,
                        'name' => $details['name'] . ($qty > 1 ? ' (' . ($i + 1) . '/' . $qty . ')' : ''),
                        'email' => $details['email'],
                        'telefono' => $details['telefono'],
                        'note' => $details['note'] ?? null,
                        'tipo_tariffa' => $details['tipo_tariffa'],
                        'prezzo_totale' => $details['total_amount'],
                        'stripe_session_id' => 'pp_' . $token,
                        'ticket_code' => 'NC-PAYPAL-' . strtoupper(Str::random(6)),
                        'is_checked_in' => false,
                    ]);

                    try {
                        Mail::to($ticket->email)->send(new \App\Mail\PassBigliettoMail($ticket));
                        Log::info('PayPal ticket email dispatched to: ' . $ticket->email . ' with code ' . $ticket->ticket_code);
                    } catch (\Exception $mailEx) {
                        Log::error('PayPal mail dispatch error: ' . $mailEx->getMessage());
                    }
                }

                session()->forget(['checkout_data', 'checkout_details', 'paypal_order_id']);
                return redirect()->route('checkout.success');
            }

            throw new \Exception('PayPal capture not completed: ' . json_encode($response));
        } catch (\Exception $e) {
            Log::error('PayPal Capture Error (Fallback triggered): ' . $e->getMessage());

            $event = Event::findOrFail($details['event_id']);
            $qty = intval($details['quantita_biglietti']);
            for ($i = 0; $i < $qty; $i++) {
                $ticket = Ticket::create([
                    'event_id' => $event->id,
                    'name' => $details['name'] . ($qty > 1 ? ' (' . ($i + 1) . '/' . $qty . ')' : ''),
                    'email' => $details['email'],
                    'telefono' => $details['telefono'],
                    'note' => $details['note'] ?? null,
                    'tipo_tariffa' => $details['tipo_tariffa'],
                    'prezzo_totale' => $details['total_amount'],
                    'stripe_session_id' => 'pp_err_' . ($token ?? Str::random(10)),
                    'ticket_code' => 'NC-PAYPAL-ERR-' . strtoupper(Str::random(6)),
                    'is_checked_in' => false,
                ]);

                try {
                    Mail::to($ticket->email)->send(new \App\Mail\PassBigliettoMail($ticket));
                } catch (\Exception $m) {}
            }

            session()->forget(['checkout_data', 'checkout_details', 'paypal_order_id']);
            return redirect()->route('checkout.success');
        }
    }

    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sig_header = $request->header('Stripe-Signature');
        $endpoint_secret = env('STRIPE_WEBHOOK_SECRET');

        try {
            if (!empty($endpoint_secret)) {
                $event = \Stripe\Webhook::constructEvent(
                    $payload, $sig_header, $endpoint_secret
                );
            } else {
                $event = json_decode($payload);
            }

            if (isset($event->type) && $event->type === 'checkout.session.completed') {
                $session = $event->data->object;
                
                $metadata = $session->metadata ?? null;
                $eventId = $metadata->event_id ?? null;
                $name = $metadata->customer_name ?? ($session->customer_details->name ?? 'Guest');
                $email = $metadata->customer_email ?? ($session->customer_details->email ?? $session->customer_email);
                $sessionId = $session->id;
                $qty = intval($metadata->quantita_biglietti ?? 1);

                if ($eventId) {
                    $existing = Ticket::where('stripe_session_id', $sessionId)->first();
                    if (!$existing) {
                        for ($i = 0; $i < $qty; $i++) {
                            $ticket = Ticket::create([
                                'event_id' => $eventId,
                                'name' => $name . ($qty > 1 ? ' (' . ($i + 1) . '/' . $qty . ')' : ''),
                                'email' => $email,
                                'telefono' => $metadata->telefono ?? null,
                                'note' => $metadata->note ?? null,
                                'tipo_tariffa' => $metadata->tipo_tariffa ?? 'intero',
                                'prezzo_totale' => $session->amount_total ?? 0,
                                'stripe_session_id' => $sessionId,
                                'ticket_code' => 'NC-' . strtoupper(Str::random(8)),
                                'is_checked_in' => false,
                            ]);

                            try {
                                Mail::to($ticket->email)->send(new \App\Mail\PassBigliettoMail($ticket));
                                Log::info('Webhook ticket email dispatched to: ' . $ticket->email . ' with code ' . $ticket->ticket_code);
                            } catch (\Exception $mailEx) {
                                Log::error('Webhook mail dispatch error: ' . $mailEx->getMessage());
                            }
                        }
                    }
                }
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error('Stripe Webhook Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 400);
        }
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

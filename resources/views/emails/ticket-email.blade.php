<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>NOISE CARTEL - Conferma Prenotazione & Pass</title>
</head>
<body style="background-color: #0a0a0a; color: #f4f4f5; font-family: monospace, Courier, sans-serif; padding: 20px; margin: 0;">
    <div style="max-width: 600px; margin: 0 auto; background: #000000; border: 2px solid #a3e635; padding: 30px; box-shadow: 0 0 25px rgba(163,230,53,0.3);">
        <!-- Header -->
        <div style="border-bottom: 1px solid #27272a; padding-bottom: 20px; margin-bottom: 25px; text-align: center;">
            <h1 style="color: #a3e635; font-size: 22px; font-weight: 900; text-transform: uppercase; letter-spacing: 2px; margin: 0;">
                // NOISE CARTEL
            </h1>
            <p style="color: #a1a1aa; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; margin: 5px 0 0 0;">
                Hard Sound System Culture &bull; Area 51 Vimercate
            </p>
        </div>

        <!-- Main Confirmation Title -->
        <div style="background-color: {{ ($ticket->status ?? 'pagato') === 'prenotato' ? 'rgba(234, 179, 8, 0.1)' : 'rgba(163, 230, 53, 0.08)' }}; border: 1px solid {{ ($ticket->status ?? 'pagato') === 'prenotato' ? '#eab308' : 'rgba(163, 230, 53, 0.3)' }}; padding: 15px; text-align: center; margin-bottom: 25px;">
            <p style="color: {{ ($ticket->status ?? 'pagato') === 'prenotato' ? '#eab308' : '#a3e635' }}; font-size: 14px; font-weight: bold; text-transform: uppercase; margin: 0; letter-spacing: 1px;">
                {{ ($ticket->status ?? 'pagato') === 'prenotato' ? 'PRENOTATO &bull; DA SALDARE ALL\'INGRESSO (10€)' : 'PAGATO ONLINE &bull; INGRESSO RISERVATO' }}
            </p>
        </div>

        <!-- Greeting & Summary -->
        <p style="font-size: 13px; color: #d4d4d8; text-transform: uppercase; margin-bottom: 15px;">
            Ciao <strong>{{ $ticket->name }}</strong>, {{ ($ticket->status ?? 'pagato') === 'prenotato' ? 'la tua prenotazione è stata registrata con successo.' : 'il tuo pagamento è stato registrato con successo.' }}
        </p>

        <div style="background-color: #09090b; border: 1px solid #27272a; padding: 20px; margin-bottom: 25px; font-size: 12px;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 6px 0; color: #a1a1aa; text-transform: uppercase;">Evento:</td>
                    <td style="padding: 6px 0; color: #ffffff; text-transform: uppercase; font-weight: bold; text-align: right;">{{ $ticket->event->title ?? 'Noise Cartel Tekno Night' }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #a1a1aa; text-transform: uppercase;">Email:</td>
                    <td style="padding: 6px 0; color: #ffffff; text-align: right;">{{ $ticket->email }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #a1a1aa; text-transform: uppercase;">Telefono:</td>
                    <td style="padding: 6px 0; color: #ffffff; text-align: right;">{{ $ticket->telefono ?? 'N/D' }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #a1a1aa; text-transform: uppercase;">Tariffa:</td>
                    <td style="padding: 6px 0; color: #a3e635; text-transform: uppercase; font-weight: bold; text-align: right;">{{ $ticket->tipo_tariffa ?? 'Intero' }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #a1a1aa; text-transform: uppercase; border-top: 1px solid #27272a; padding-top: 10px;">Codice Biglietto:</td>
                    <td style="padding: 6px 0; color: #a3e635; text-transform: uppercase; font-weight: bold; text-align: right; border-top: 1px solid #27272a; padding-top: 10px; font-size: 14px;">{{ $ticket->ticket_code }}</td>
                </tr>
            </table>
        </div>

        <!-- QR Code Section -->
        <div style="text-align: center; background-color: #000000; border: 1px dashed #a3e635; padding: 25px; margin-bottom: 25px;">
            <p style="font-size: 11px; color: #a3e635; text-transform: uppercase; letter-spacing: 1px; margin-top: 0; margin-bottom: 15px;">
                // QR CODE UFFICIALE PER IL CHECK-IN IN CASSA
            </p>
            @php
                $checkinUrl = route('admin.checkin', $ticket->ticket_code);
                $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' . urlencode($checkinUrl);
            @endphp
            <img src="{{ $qrCodeUrl }}" alt="QR Code Ingresso" style="width: 160px; height: 160px; border: 4px solid #a3e635; background: #fff; padding: 5px;">
            <p style="font-size: 10px; color: #71717a; text-transform: uppercase; margin-top: 15px; margin-bottom: 0;">
                Codice Univoco: {{ $ticket->ticket_code }}
            </p>
        </div>

        <!-- Final Instructions -->
        <div style="background-color: rgba(239, 68, 68, 0.05); border: 1px solid rgba(239, 68, 68, 0.3); padding: 15px; text-align: center; margin-bottom: 25px;">
            <p style="color: #f87171; font-size: 11px; text-transform: uppercase; margin: 0; line-height: 1.5;">
                Mostra questa email o il PDF in allegato direttamente sul tuo smartphone all'ingresso dell'Area 51 di Vimercate.
            </p>
        </div>

        <!-- Footer -->
        <div style="text-align: center; border-top: 1px solid #27272a; margin-top: 25px; padding-top: 20px;">
            <p style="color: #71717a; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; margin: 0;">
                Collettivo NOISE CARTEL &bull; Hard Sound System Culture
            </p>
        </div>
    </div>
</body>
</html>

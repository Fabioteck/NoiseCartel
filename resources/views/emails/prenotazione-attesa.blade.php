<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>NOISE CARTEL - Istruzioni di Pagamento</title>
</head>
<body style="background-color: #0a0a0a; color: #f4f4f5; font-family: monospace, Courier, sans-serif; padding: 20px; margin: 0;">
    <div style="max-width: 600px; margin: 0 auto; background: #000000; border: 2px solid #eab308; padding: 30px; box-shadow: 0 0 25px rgba(234,179,8,0.3);">
        <!-- Header -->
        <div style="border-bottom: 1px solid #27272a; padding-bottom: 20px; margin-bottom: 25px; text-align: center;">
            <h1 style="color: #a3e635; font-size: 22px; font-weight: 900; text-transform: uppercase; letter-spacing: 2px; margin: 0;">
                // NOISE CARTEL
            </h1>
            <p style="color: #a1a1aa; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; margin: 5px 0 0 0;">
                Hard Sound System Culture • Area 51 Vimercate
            </p>
        </div>

        <!-- Status Notice -->
        <div style="background-color: rgba(234, 179, 8, 0.1); border: 1px solid #eab308; padding: 15px; text-align: center; margin-bottom: 25px;">
            <p style="color: #eab308; font-size: 13px; font-weight: bold; text-transform: uppercase; margin: 0; letter-spacing: 1px;">
                PRENOTAZIONE REGISTRATA • IN ATTESA DI PAGAMENTO
            </p>
        </div>

        <!-- Greeting -->
        <p style="font-size: 13px; color: #d4d4d8; text-transform: uppercase; margin-bottom: 15px;">
            Ciao <strong>{{ $ticket->name }}</strong>, la tua prenotazione è stata registrata con successo nel sistema di prevendita Noise Cartel.
        </p>

        <!-- Payment Instructions with Event Manager Details & Clickable Links -->
        @php
            $mgrName = $ticket->event->manager_name ?? 'Mattia Doge';
            $mgrPhone = $ticket->event->manager_phone ?? '3791709578';
            $mgrEmail = $ticket->event->manager_email ?? 'ghidinimattia548@gmail.com';
            $mgrWhatsapp = $ticket->event->manager_whatsapp ?? '3791709578';
            $mgrInsta = $ticket->event->manager_instagram ?? '@DOGE.J96';
            $mgrQr = $ticket->event->manager_qr_path ?? null;
        @endphp

        <div style="background-color: rgba(163, 230, 53, 0.05); border: 1px solid rgba(163, 230, 53, 0.3); padding: 20px; margin-bottom: 25px;">
            <p style="color: #a3e635; font-size: 12px; font-weight: bold; text-transform: uppercase; margin-top: 0; margin-bottom: 10px; letter-spacing: 1px;">
                // ISTRUZIONI DI PAGAMENTO & CONTATTO STAFF
            </p>
            <p style="color: #f4f4f5; font-size: 12px; line-height: 1.6; margin: 0 0 15px 0;">
                Hai prenotato <strong>{{ $ticket->tipo_tariffa === 'club' ? '1 pass (Tessera Club)' : '1 posto' }}</strong> (Totale: <strong style="color: #eab308;">{{ number_format(($ticket->prezzo_totale ?? 0) / 100, 2) }} &euro;</strong>). Per ricevere il biglietto elettronico definitivo valido con il <strong>QR Code d'ingresso</strong>, contatta il responsabile <strong>{{ $mgrName }}</strong> ed effettua il pagamento.
            </p>
            <div style="background-color: #000000; border: 1px solid #27272a; padding: 15px; font-size: 12px;">
                <p style="margin: 0 0 8px 0; color: #a1a1aa;">&#x1f4f1; TELEFONO / WHATSAPP: <a href="tel:{{ $mgrPhone }}" style="color: #a3e635; font-weight: bold; text-decoration: underline;">{{ $mgrPhone }}</a> | <a href="https://wa.me/{{ $mgrWhatsapp }}" style="color: #a3e635; font-weight: bold; text-decoration: underline;">CHAT WHATSAPP</a></p>
                <p style="margin: 0 0 8px 0; color: #a1a1aa;">&#x1f4e7; EMAIL GESTIONE: <a href="mailto:{{ $mgrEmail }}" style="color: #ffffff; font-weight: bold; text-decoration: underline;">{{ $mgrEmail }}</a></p>
                <p style="margin: 0; color: #a1a1aa;">&#x1f4b3; REVOLUT / INSTAGRAM: <strong style="color: #eab308;">{{ $mgrInsta }}</strong></p>
            </div>

            @if($mgrQr)
                <div style="text-align: center; margin-top: 15px; padding-top: 15px; border-top: 1px dashed #27272a;">
                    <p style="font-size: 10px; color: #a3e635; text-transform: uppercase; margin-bottom: 10px;">// QR CODE REVOLUT PER PAGAMENTO</p>
                    <img src="{{ asset($mgrQr) }}" alt="QR Code" style="width: 120px; height: 120px; border: 2px solid #a3e635; background: #fff; padding: 4px;">
                </div>
            @endif
        </div>

        <!-- Details Box -->
        <div style="background-color: #09090b; border: 1px solid #27272a; padding: 20px; margin-bottom: 25px; font-size: 12px;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 6px 0; color: #a1a1aa; text-transform: uppercase;">Evento:</td>
                    <td style="padding: 6px 0; color: #ffffff; text-transform: uppercase; font-weight: bold; text-align: right;">{{ $ticket->event->title ?? 'Noise Cartel Tekno Night' }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #a1a1aa; text-transform: uppercase;">Totale Dovuto:</td>
                    <td style="padding: 6px 0; color: #eab308; text-transform: uppercase; font-weight: bold; text-align: right; font-size: 14px;">{{ number_format(($ticket->prezzo_totale ?? 0) / 100, 2) }} &euro;</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #a1a1aa; text-transform: uppercase;">Tariffa:</td>
                    <td style="padding: 6px 0; color: #a3e635; text-transform: uppercase; font-weight: bold; text-align: right;">{{ $ticket->tipo_tariffa ?? 'Intero' }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #a1a1aa; text-transform: uppercase;">Codice Prenotazione:</td>
                    <td style="padding: 6px 0; color: #a3e635; text-transform: uppercase; font-weight: bold; text-align: right; border-top: 1px solid #27272a; padding-top: 10px; font-size: 14px;">{{ $ticket->ticket_code }}</td>
                </tr>
            </table>
        </div>

        <!-- Note / Support Info -->
        <div style="background-color: #000000; border: 1px dashed #27272a; padding: 15px; text-align: center; margin-bottom: 25px;">
            <p style="color: #a1a1aa; font-size: 11px; text-transform: uppercase; margin: 0; line-height: 1.5;">
                Una volta effettuato il pagamento con {{ $mgrName }}, la prevendita verrà sbloccata e riceverai il pass ufficiale con QR Code via email.
            </p>
        </div>

        <!-- Footer -->
        <div style="text-align: center; border-top: 1px solid #27272a; margin-top: 25px; padding-top: 20px;">
            <p style="color: #71717a; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; margin: 0;">
                Collettivo NOISE CARTEL • Hard Sound System Culture
            </p>
        </div>
    </div>
</body>
</html>

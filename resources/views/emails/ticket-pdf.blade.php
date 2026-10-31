<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <title>NOISE CARTEL - Biglietto Ingresso</title>
    <style>
        body { font-family: 'Helvetica', Arial, sans-serif; background-color: #09090b; color: #f4f4f5; margin: 0; padding: 20px; }
        .ticket-card { border: 2px solid #a3e635; background-color: #000; padding: 30px; max-width: 600px; margin: 0 auto; box-shadow: 0 0 20px rgba(163,230,53,0.3); }
        .header { text-align: center; border-bottom: 1px dashed #a3e635; padding-bottom: 20px; margin-bottom: 20px; }
        .brand { font-size: 28px; font-weight: 900; color: #a3e635; letter-spacing: 2px; text-transform: uppercase; }
        .subtitle { font-size: 12px; color: #a1a1aa; text-transform: uppercase; margin-top: 5px; }
        .info-grid { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .info-grid td { padding: 8px 0; font-size: 14px; text-transform: uppercase; }
        .label { color: #a1a1aa; font-weight: bold; width: 40%; }
        .value { color: #fff; font-weight: bold; }
        .qr-section { text-align: center; border-top: 1px dashed #a3e635; padding-top: 20px; }
        .code { font-size: 16px; font-weight: bold; color: #a3e635; margin-top: 10px; letter-spacing: 3px; }
    </style>
</head>
<body>
    <div class="ticket-card">
        <div class="header">
            <div class="brand">NOISE CARTEL</div>
            <div class="subtitle">Hard Sound System Culture • Ticket Pass</div>
        </div>

        <div style="text-align: center; background-color: {{ ($ticket->status ?? 'pagato') === 'prenotato' ? 'rgba(234, 179, 8, 0.15)' : 'rgba(163, 230, 53, 0.15)' }}; border: 1px solid {{ ($ticket->status ?? 'pagato') === 'prenotato' ? '#eab308' : '#a3e635' }}; padding: 10px; margin-bottom: 20px;">
            <span style="font-size: 11px; font-weight: bold; color: {{ ($ticket->status ?? 'pagato') === 'prenotato' ? '#eab308' : '#a3e635' }}; text-transform: uppercase; letter-spacing: 1px;">
                {{ ($ticket->status ?? 'pagato') === 'prenotato' ? 'PRENOTATO - DA SALDARE ALL\'INGRESSO (10€)' : 'PAGATO ONLINE • INGRESSO RISERVATO' }}
            </span>
        </div>

        <table class="info-grid">
            <tr>
                <td class="label">Titolare:</td>
                <td class="value">{{ $ticket->name }}</td>
            </tr>
            <tr>
                <td class="label">Evento:</td>
                <td class="value">{{ $ticket->event->title ?? 'NOISE CARTEL' }}</td>
            </tr>
            <tr>
                <td class="label">Location:</td>
                <td class="value">{{ $ticket->event->location ?? 'AREA 51 VIMERCATE' }}</td>
            </tr>
            <tr>
                <td class="label">Città:</td>
                <td class="value">{{ $ticket->event->city ?? 'VIMERCATE' }}</td>
            </tr>
            <tr>
                <td class="label">Data & Ora:</td>
                <td class="value">{{ $ticket->event?->date ? $ticket->event->date->format('d.m.Y - H:i') : '21.11.2026 - 22:00' }}</td>
            </tr>
        </table>

        <div class="qr-section">
            <div style="background: #fff; display: inline-block; padding: 10px;">
                {!! QrCode::format('svg')->size(140)->generate($ticket->ticket_code) !!}
            </div>
            <div class="code">CODE: {{ $ticket->ticket_code }}</div>
        </div>
    </div>
</body>
</html>

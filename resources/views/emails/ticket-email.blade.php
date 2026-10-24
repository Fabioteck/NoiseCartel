<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>NOISE CARTEL - Biglietto</title>
</head>
<body style="background-color: #000; color: #f4f4f5; font-family: monospace; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #09090b; border: 1px solid #a3e635; padding: 30px;">
        <h2 style="color: #a3e635; text-transform: uppercase;">PRENOTAZIONE CONFERMATA - NOISE CARTEL</h2>
        <p>Ciao <strong>{{ $ticket->name }}</strong>,</p>
        <p>Il pagamento è stato completato con successo. In allegato trovi il tuo pass d'ingresso in formato PDF con il QR Code ufficiale.</p>
        <p><strong>Codice Biglietto:</strong> {{ $ticket->ticket_code }}</p>
        <p>Ci vediamo in pista!</p>
        <p style="color: #a1a1aa; font-size: 12px; margin-top: 30px;">Collettivo NOISE CARTEL &bull; Hard Sound System Culture</p>
    </div>
</body>
</html>

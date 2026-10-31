<?php

namespace App\Exports;

use App\Models\Ticket;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TicketsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Ticket::with('event')->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Nome Partecipante',
            'Email',
            'Telefono',
            'Codice Pass',
            'Tariffa',
            'Stato Ingresso',
            'Data Prenotazione'
        ];
    }

    public function map($ticket): array
    {
        return [
            $ticket->name,
            $ticket->email,
            $ticket->telefono ?? 'N/D',
            $ticket->ticket_code,
            strtoupper($ticket->tipo_tariffa ?? 'intero'),
            $ticket->is_checked_in ? 'ENTRATO' : 'CONTROLLA',
            $ticket->created_at->format('d/m/Y H:i'),
        ];
    }
}

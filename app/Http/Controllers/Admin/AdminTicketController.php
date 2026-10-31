<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminTicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('event')->orderBy('created_at', 'desc')->paginate(10);
        $totalPrenotati = Ticket::count();
        $postiRimanenti = max(0, 200 - $totalPrenotati);
        return view('admin.tickets.index', compact('tickets', 'totalPrenotati', 'postiRimanenti'));
    }

    public function export()
    {
        try {
            $fileName = 'lista-biglietti-noisecartel-' . date('Y-m-d_H-i-s') . '.csv';
            $tickets = Ticket::with('event')->orderBy('created_at', 'desc')->get();

            $headers = [
                "Content-type"        => "text/csv; charset=UTF-8",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];

            $callback = function() use ($tickets) {
                $file = fopen('php://output', 'w');
                // UTF-8 BOM for Excel compatibility
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                
                fputcsv($file, ['Nome Partecipante', 'Email', 'Telefono', 'Codice Pass', 'Tariffa', 'Stato Ingresso', 'Data Prenotazione']);

                foreach ($tickets as $ticket) {
                    fputcsv($file, [
                        $ticket->name,
                        $ticket->email,
                        $ticket->telefono ?? 'N/D',
                        $ticket->ticket_code,
                        strtoupper($ticket->tipo_tariffa ?? 'intero'),
                        $ticket->is_checked_in ? 'ENTRATO' : 'CONTROLLA',
                        $ticket->created_at->format('d/m/Y H:i'),
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            Log::error('CSV Export Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Errore durante l\'esportazione CSV: ' . $e->getMessage());
        }
    }

    public function show($stripe_session_id)
    {
        $tickets = Ticket::with('event')->where('stripe_session_id', $stripe_session_id)->get();
        if ($tickets->isEmpty()) {
            abort(404, 'Transazione non trovata.');
        }

        $primaryTicket = $tickets->first();

        return view('admin.tickets.show', compact('tickets', 'primaryTicket', 'stripe_session_id'));
    }

    public function destroy($stripe_session_id)
    {
        Ticket::where('stripe_session_id', $stripe_session_id)->delete();
        return redirect()->route('admin.tickets.index')->with('success', 'Transazione e pass associati annullati ed eliminati con successo.');
    }
}

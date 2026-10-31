<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Exports\TicketsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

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
        return Excel::download(new TicketsExport, 'lista-biglietti-noisecartel.xlsx');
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

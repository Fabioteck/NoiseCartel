<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class AdminTicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('event')->latest()->paginate(20);
        return view('admin.tickets.index', compact('tickets'));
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
}

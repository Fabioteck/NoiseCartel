<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminEventController extends Controller
{
    public function index()
    {
        $events = Event::latest('date')->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'date' => 'required|date',
            'price_cents' => 'required|integer|min:0',
            'tickets_limit' => 'required|integer|min:1',
            'flyer' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'is_active' => 'nullable|boolean',
            'prenotazioni_attive' => 'nullable|boolean',
            'accetta_stripe' => 'nullable|boolean',
            'accetta_paypal' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['prenotazioni_attive'] = $request->has('prenotazioni_attive');
        $validated['accetta_stripe'] = $request->has('accetta_stripe');
        $validated['accetta_paypal'] = $request->has('accetta_paypal');

        if ($request->hasFile('flyer')) {
            $path = $request->file('flyer')->store('flyers', 'public');
            $validated['flyer_path'] = $path;
        }

        Event::create($validated);

        return redirect()->route('admin.events.index')->with('success', 'Evento creato con successo.');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'date' => 'required|date',
            'price_cents' => 'required|integer|min:0',
            'tickets_limit' => 'required|integer|min:1',
            'flyer' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'is_active' => 'nullable|boolean',
            'prenotazioni_attive' => 'nullable|boolean',
            'accetta_stripe' => 'nullable|boolean',
            'accetta_paypal' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['prenotazioni_attive'] = $request->has('prenotazioni_attive');
        $validated['accetta_stripe'] = $request->has('accetta_stripe');
        $validated['accetta_paypal'] = $request->has('accetta_paypal');

        if ($request->hasFile('flyer')) {
            if ($event->flyer_path) {
                Storage::disk('public')->delete($event->flyer_path);
            }
            $path = $request->file('flyer')->store('flyers', 'public');
            $validated['flyer_path'] = $path;
        }

        $event->update($validated);

        return redirect()->route('admin.events.index')->with('success', 'Evento aggiornato con successo.');
    }

    public function destroy(Event $event)
    {
        if ($event->flyer_path) {
            Storage::disk('public')->delete($event->flyer_path);
        }
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Evento eliminato con successo.');
    }
}

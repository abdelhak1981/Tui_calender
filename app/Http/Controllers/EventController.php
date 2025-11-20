<?php
namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class EventController extends Controller
{
    // Alle Events für Kalender (JSON)
    public function index()
    {
        $events = Event::with('user')
            ->whereMonth('start_datetime', Carbon::now()->month)
            ->get()
            ->map(function($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'body' => $event->description,
                    'start' => $event->start_datetime->toIso8601String(),
                    'end' => $event->end_datetime->toIso8601String(),
                    'creator' => $event->user->name
                ];
            });

        return response()->json($events);
    }

    // Event speichern
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_datetime' => 'required|date',
            'end_datetime' => 'required|date|after:start_datetime'
        ]);

        $validated['user_id'] = auth()->id();

        $event = Event::create($validated);
        
        return response()->json([
            'success' => true,
            'event' => $event
        ]);
    }

    // Event aktualisieren
    public function update(Request $request, Event $event)
    {
        $this->authorize('update', $event);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_datetime' => 'required|date',
            'end_datetime' => 'required|date|after:start_datetime'
        ]);

        $event->update($validated);
        
        return response()->json(['success' => true]);
    }

    // Event löschen
    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);
        
        $event->delete();
        
        return response()->json(['success' => true]);
    }

    // PDF Export
    public function exportPDF()
    {
        $events = Event::with('user')
            ->whereMonth('start_datetime', Carbon::now()->month)
            ->orderBy('start_datetime')
            ->get();

        $pdf = Pdf::loadView('pdf.events', [
            'events' => $events,
            'month' => Carbon::now()->format('F Y')
        ]);

        return $pdf->download('kalender-' . Carbon::now()->format('Y-m') . '.pdf');
    }
}
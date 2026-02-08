<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'upcoming');

        if ($tab === 'upcoming') {
            $events = Event::active()
                ->upcoming()
                ->paginate(9);
        } else {
            $events = Event::active()
                ->past()
                ->paginate(9);
        }

        return view('events.index', compact('events', 'tab'));
    }

    public function show($id)
    {
        $event = Event::with('materials')->findOrFail($id);

        // Get related events (upcoming events)
        $relatedEvents = Event::active()
            ->upcoming()
            ->where('id', '!=', $event->id)
            ->limit(3)
            ->get();

        return view('events.show', compact('event', 'relatedEvents'));
    }
}
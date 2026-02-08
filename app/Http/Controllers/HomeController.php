<?php

namespace App\Http\Controllers;

use App\Models\Carousel;
use App\Models\DailyWord;
use App\Models\Event;
use App\Models\Sermon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Carousel slides
        $carousels = Carousel::active()
            ->ordered()
            ->get();

        // Today's daily word
        $todayWord = DailyWord::active()
            ->today()
            ->first();

        // If no word for today, get the latest
        if (!$todayWord) {
            $todayWord = DailyWord::active()
                ->orderBy('date', 'desc')
                ->first();
        }

        // Upcoming events (next 3)
        $upcomingEvents = Event::active()
            ->upcoming()
            ->limit(3)
            ->get();

        // Latest sermons
        $latestSermons = Sermon::active()
            ->with('series')
            ->recent(3)
            ->get();

        return view('home', compact(
            'carousels',
            'todayWord',
            'upcomingEvents',
            'latestSermons'
        ));
    }
}
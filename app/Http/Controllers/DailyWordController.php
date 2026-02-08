<?php

namespace App\Http\Controllers;

use App\Models\DailyWord;
use Illuminate\Http\Request;

class DailyWordController extends Controller
{
    public function index(Request $request)
    {
        $query = DailyWord::active();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('verse', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by month
        if ($request->filled('month') && $request->filled('year')) {
            $query->byMonth($request->month, $request->year);
        }

        $dailyWords = $query->orderBy('date', 'desc')
            ->paginate(15);

        // Get available months for filter
        $availableMonths = DailyWord::active()
            ->selectRaw('DISTINCT YEAR(date) as year, MONTH(date) as month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('daily-word.index', compact('dailyWords', 'availableMonths'));
    }

    public function show($id)
    {
        $dailyWord = DailyWord::findOrFail($id);

        // Get previous and next
        $previous = DailyWord::active()
            ->where('date', '<', $dailyWord->date)
            ->orderBy('date', 'desc')
            ->first();

        $next = DailyWord::active()
            ->where('date', '>', $dailyWord->date)
            ->orderBy('date', 'asc')
            ->first();

        return view('daily-word.show', compact('dailyWord', 'previous', 'next'));
    }
}
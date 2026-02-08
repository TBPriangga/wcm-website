<?php

namespace App\Http\Controllers;

use App\Models\Sermon;
use App\Models\SermonSeries;
use Illuminate\Http\Request;

class SermonController extends Controller
{
    public function index(Request $request)
    {
        $query = Sermon::active()->with('series');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('preacher', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by series
        if ($request->filled('series')) {
            $query->where('series_id', $request->series);
        }

        // Filter by preacher
        if ($request->filled('preacher')) {
            $query->byPreacher($request->preacher);
        }

        $sermons = $query->orderBy('date', 'desc')
            ->paginate(12);

        // Get sermon series for filter
        $sermonSeries = SermonSeries::active()
            ->orderBy('start_date', 'desc')
            ->get();

        // Get unique preachers
        $preachers = Sermon::active()
            ->selectRaw('DISTINCT preacher')
            ->orderBy('preacher')
            ->pluck('preacher');

        return view('sermons.index', compact('sermons', 'sermonSeries', 'preachers'));
    }

    public function showSeries($id)
    {
        $series = SermonSeries::findOrFail($id);

        $sermons = Sermon::active()
            ->where('series_id', $id)
            ->orderBy('date', 'desc')
            ->paginate(12);

        return view('sermons.series', compact('series', 'sermons'));
    }

    public function show($id)
    {
        $sermon = Sermon::with(['series', 'materials'])
            ->findOrFail($id);

        // Get related sermons (same series)
        $relatedSermons = Sermon::active()
            ->where('series_id', $sermon->series_id)
            ->where('id', '!=', $sermon->id)
            ->orderBy('date', 'desc')
            ->limit(3)
            ->get();

        return view('sermons.show', compact('sermon', 'relatedSermons'));
    }
}
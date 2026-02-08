<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DailyWord;
use App\Models\Sermon;
use App\Models\SermonSeries;
use App\Models\Event;
use App\Models\FormSubmission;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $stats = [
            'total_members' => User::members()->count(),
            'total_users' => User::count(),
            'total_events' => Event::count(),
            'upcoming_events' => Event::upcoming()->count(),
            'total_sermons' => Sermon::count(),
            'active_series' => SermonSeries::active()->count(),
            'pending_forms' => FormSubmission::pending()->count(),
            'birthday_this_week' => User::birthdayThisWeek()->count(),
        ];

        // Upcoming Events (next 7 days)
        $upcomingEvents = Event::upcoming()
            ->where('date', '<=', now()->addDays(7))
            ->orderBy('date', 'asc')
            ->limit(5)
            ->get();

        // Recent Form Submissions
        $recentForms = FormSubmission::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Birthday This Week
        $birthdayUsers = User::birthdayThisWeek()
            ->orderBy('birth_month', 'asc')
            ->orderBy('birth_day', 'asc')
            ->get();

        // Recent Registrations (last 30 days)
        $recentUsers = User::where('created_at', '>=', now()->subDays(30))
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'upcomingEvents',
            'recentForms',
            'birthdayUsers',
            'recentUsers'
        ));
    }
}
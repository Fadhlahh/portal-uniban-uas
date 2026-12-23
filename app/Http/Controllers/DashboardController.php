<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::count(),
            'news' => News::count(),
            'announcements' => Announcement::count(),
            'academic_events' => AcademicEvent::count(),
            'study_programs' => StudyProgram::count(),
            'facilities' => Facility::count(),
        ];

        $latestNews = News::latest()->take(5)->get();
        $latestEvents = AcademicEvent::orderBy('start_date', 'asc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestNews', 'latestEvents'));
    }
}

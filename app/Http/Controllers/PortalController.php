<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\PortalSetting;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function index(): View
    {
        $setting = PortalSetting::first();
        $news = News::where('is_published', true)->latest('published_at')->take(3)->get();
        $announcements = Announcement::where('is_published', true)->latest('published_at')->take(4)->get();
        $studyPrograms = StudyProgram::where('is_active', true)->take(6)->get();
        $facilities = Facility::where('is_active', true)->take(4)->get();
        
        $upcomingEvents = AcademicEvent::where('is_published', true)
            ->where('end_date', '>=', now()->toDateString())
            ->orderBy('start_date', 'asc')
            ->take(5)
            ->get();

        return view('portal.index', compact(
            'setting',
            'news',
            'announcements',
            'studyPrograms',
            'facilities',
            'upcomingEvents'
        ));
    }

    public function kalenderAkademik(Request $request): View
    {
        $setting = PortalSetting::first();
        
        $query = AcademicEvent::where('is_published', true);

        if ($request->filled('semester') && $request->semester !== 'Semua') {
            $query->where('semester', $request->semester);
        }

        if ($request->filled('academic_year') && $request->academic_year !== 'Semua') {
            $query->where('academic_year', $request->academic_year);
        }

        if ($request->filled('category') && $request->category !== 'Semua') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $events = $query->orderBy('start_date', 'asc')->paginate(10)->withQueryString();

        $academicYears = AcademicEvent::select('academic_year')->distinct()->pluck('academic_year');
        $categories = AcademicEvent::select('category')->distinct()->pluck('category');

        return view('portal.kalender-akademik', compact('setting', 'events', 'academicYears', 'categories'));
    }

    public function kalenderDetail(string $slug): View
    {
        $setting = PortalSetting::first();
        $event = AcademicEvent::where('slug', $slug)->where('is_published', true)->firstOrFail();
        
        $relatedEvents = AcademicEvent::where('is_published', true)
            ->where('id', '!=', $event->id)
            ->where('semester', $event->semester)
            ->take(4)
            ->get();

        return view('portal.kalender-detail', compact('setting', 'event', 'relatedEvents'));
    }

    public function berita(Request $request): View
    {
        $setting = PortalSetting::first();
        $query = News::where('is_published', true);

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $request->search . '%');
            });
        }

        $newsList = $query->latest('published_at')->paginate(6)->withQueryString();

        return view('portal.berita', compact('setting', 'newsList'));
    }

    public function beritaDetail(string $slug): View
    {
        $setting = PortalSetting::first();
        $news = News::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $recentNews = News::where('is_published', true)->where('id', '!=', $news->id)->latest('published_at')->take(4)->get();

        return view('portal.berita-detail', compact('setting', 'news', 'recentNews'));
    }

    public function pengumuman(Request $request): View
    {
        $setting = PortalSetting::first();
        $query = Announcement::where('is_published', true);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $announcements = $query->orderBy('is_pinned', 'desc')->latest('published_at')->paginate(8)->withQueryString();

        return view('portal.pengumuman', compact('setting', 'announcements'));
    }

    public function pengumumanDetail(string $slug): View
    {
        $setting = PortalSetting::first();
        $announcement = Announcement::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $recentAnnouncements = Announcement::where('is_published', true)->where('id', '!=', $announcement->id)->latest('published_at')->take(4)->get();

        return view('portal.pengumuman-detail', compact('setting', 'announcement', 'recentAnnouncements'));
    }

    public function programStudi(Request $request): View
    {
        $setting = PortalSetting::first();
        $query = StudyProgram::where('is_active', true);

        if ($request->filled('degree') && $request->degree !== 'Semua') {
            $query->where('degree_level', $request->degree);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $studyPrograms = $query->orderBy('name', 'asc')->paginate(9)->withQueryString();

        return view('portal.program-studi', compact('setting', 'studyPrograms'));
    }

    public function programStudiDetail(string $slug): View
    {
        $setting = PortalSetting::first();
        $program = StudyProgram::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('portal.program-studi-detail', compact('setting', 'program'));
    }

    public function fasilitas(Request $request): View
    {
        $setting = PortalSetting::first();
        $query = Facility::where('is_active', true);

        if ($request->filled('category') && $request->category !== 'Semua') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $facilities = $query->orderBy('name', 'asc')->paginate(8)->withQueryString();
        $categories = Facility::select('category')->distinct()->pluck('category');

        return view('portal.fasilitas', compact('setting', 'facilities', 'categories'));
    }
}

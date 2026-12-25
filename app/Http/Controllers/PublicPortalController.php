<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Enums\GrantStatus;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Grant;
use App\Models\InstitutionProfile;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function home(): View
    {
        $grants = Grant::where('status', GrantStatus::Open)
            ->orderBy('deadline_date')
            ->limit(3)
            ->get();

        $news = News::where('status', ContentStatus::Published)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $announcements = Announcement::where('status', ContentStatus::Published)
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        $programs = StudyProgram::where('is_active', true)
            ->orderBy('faculty')
            ->limit(4)
            ->get();

        $facilities = Facility::where('is_active', true)->latest()->limit(3)->get();

        return view('public.home', [
            'grants' => $grants,
            'news' => $news,
            'announcements' => $announcements,
            'programs' => $programs,
            'facilities' => $facilities,
            'stats' => [
                'open_grants' => Grant::where('status', GrantStatus::Open)->count(),
                'penelitian' => Grant::where('category', 'penelitian')->count(),
                'pengabdian' => Grant::where('category', 'pengabdian')->count(),
            ],
            'profile' => InstitutionProfile::pluck('value', 'key'),
            'chairPhoto' => InstitutionProfile::where('key', 'chair_photo')->first()?->imageUrl(),
        ]);
    }

    public function profile(): View
    {
        return view('public.profile', [
            'profile' => InstitutionProfile::pluck('value', 'key'),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $news = News::where('status', ContentStatus::Published)
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->whereRaw('LOWER(title) LIKE ?', ['%'.mb_strtolower($request->q).'%']);
            })
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.news.index', compact('news'));
    }

    public function newsShow(News $news): View
    {
        abort_unless($news->status === ContentStatus::Published, 404);

        return view('public.news.show', compact('news'));
    }

    public function announcementIndex(): View
    {
        $announcements = Announcement::where('status', ContentStatus::Published)
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('public.announcements.index', compact('announcements'));
    }

    public function announcementShow(Announcement $announcement): View
    {
        abort_unless($announcement->status === ContentStatus::Published, 404);

        return view('public.announcements.show', compact('announcement'));
    }

    public function facilityIndex(): View
    {
        $facilities = Facility::where('is_active', true)
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('public.facilities.index', compact('facilities'));
    }

    public function facilityShow(Facility $facility): View
    {
        abort_unless($facility->is_active, 404);

        return view('public.facilities.show', compact('facility'));
    }

    public function studyProgramIndex(): View
    {
        $programs = StudyProgram::where('is_active', true)
            ->orderBy('faculty')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('public.study-programs.index', compact('programs'));
    }
}

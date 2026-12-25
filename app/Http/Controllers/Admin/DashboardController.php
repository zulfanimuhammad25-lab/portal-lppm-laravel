<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Enums\GrantStatus;
use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Grant;
use App\Models\News;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'open_grants' => Grant::where('status', GrantStatus::Open)->count(),
            'total_grants' => Grant::count(),
            'published_news' => News::where('status', ContentStatus::Published)->count(),
            'announcements' => Announcement::count(),
            'facilities' => Facility::count(),
            'users' => User::count(),
        ];

        $deadlines = Grant::where('status', GrantStatus::Open)
            ->orderBy('deadline_date')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'deadlines'));
    }
}

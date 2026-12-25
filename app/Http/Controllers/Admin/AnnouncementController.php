<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::latest()->paginate(10)->withQueryString();

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create(): View
    {
        return view('admin.announcements.create', [
            'announcement' => new Announcement(['status' => ContentStatus::Draft, 'is_pinned' => false]),
        ]);
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_pinned'] = $request->boolean('is_pinned');
        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }
        if ($data['status'] === ContentStatus::Published && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }
        $data['user_id'] = $request->user()->id;

        Announcement::create($data);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validated();
        $data['is_pinned'] = $request->boolean('is_pinned');
        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }
        if ($data['status'] === ContentStatus::Published && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }

        $announcement->update($data);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}

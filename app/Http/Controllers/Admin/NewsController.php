<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $news = News::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->whereRaw('LOWER(title) LIKE ?', ['%'.mb_strtolower($request->q).'%']);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', compact('news'));
    }

    public function create(): View
    {
        return view('admin.news.create', [
            'article' => new News(['status' => ContentStatus::Draft, 'category' => 'Umum']),
        ]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('thumbnail');
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')
                ->store('news', config('filesystems.media_disk', 'public'));
        }
        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }
        if ($data['status'] === ContentStatus::Published && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }
        $data['user_id'] = $request->user()->id;

        News::create($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', ['article' => $news]);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->safe()->except('thumbnail');
        if ($request->hasFile('thumbnail')) {
            if ($news->thumbnail_path) {
                Storage::disk(config('filesystems.media_disk', 'public'))->delete($news->thumbnail_path);
            }
            $data['thumbnail_path'] = $request->file('thumbnail')
                ->store('news', config('filesystems.media_disk', 'public'));
        }
        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }
        if ($data['status'] === ContentStatus::Published && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        if ($news->thumbnail_path) {
            Storage::disk(config('filesystems.media_disk', 'public'))->delete($news->thumbnail_path);
        }
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }
}

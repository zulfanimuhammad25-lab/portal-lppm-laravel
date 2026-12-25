<?php

namespace App\Http\Controllers\Admin;

use App\Enums\GrantCategory;
use App\Enums\GrantStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGrantRequest;
use App\Http\Requests\UpdateGrantRequest;
use App\Models\Grant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GrantController extends Controller
{
    public function index(Request $request): View
    {
        $grants = Grant::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = '%'.mb_strtolower($request->q).'%';
                $query->where(fn ($sub) => $sub
                    ->whereRaw('LOWER(title) LIKE ?', [$keyword])
                    ->orWhereRaw('LOWER(scheme) LIKE ?', [$keyword]));
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.grants.index', [
            'grants' => $grants,
            'categories' => GrantCategory::cases(),
            'statuses' => GrantStatus::cases(),
            'summary' => [
                'total' => Grant::count(),
                'open' => Grant::where('status', GrantStatus::Open)->count(),
                'upcoming' => Grant::where('status', GrantStatus::Upcoming)->count(),
                'closed' => Grant::where('status', GrantStatus::Closed)->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.grants.create', [
            'grant' => new Grant(['status' => GrantStatus::Draft, 'fiscal_year' => (int) date('Y')]),
            'categories' => GrantCategory::cases(),
            'statuses' => GrantStatus::cases(),
        ]);
    }

    public function store(StoreGrantRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['banner']);

        if ($request->hasFile('banner')) {
            $data['banner_path'] = $request->file('banner')
                ->store('grants', config('filesystems.media_disk', 'public'));
        }

        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }

        $data['user_id'] = $request->user()->id;

        Grant::create($data);

        return redirect()->route('admin.grants.index')->with('success', 'Hibah berhasil ditambahkan.');
    }

    public function edit(Grant $grant): View
    {
        return view('admin.grants.edit', [
            'grant' => $grant,
            'categories' => GrantCategory::cases(),
            'statuses' => GrantStatus::cases(),
        ]);
    }

    public function update(UpdateGrantRequest $request, Grant $grant): RedirectResponse
    {
        $data = $request->validated();
        unset($data['banner']);

        if ($request->hasFile('banner')) {
            $this->deleteFile($grant->banner_path);
            $data['banner_path'] = $request->file('banner')
                ->store('grants', config('filesystems.media_disk', 'public'));
        }

        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }

        $grant->update($data);

        return redirect()->route('admin.grants.index')->with('success', 'Hibah berhasil diperbarui.');
    }

    public function destroy(Grant $grant): RedirectResponse
    {
        $this->deleteFile($grant->banner_path);
        $grant->delete();

        return redirect()->route('admin.grants.index')->with('success', 'Hibah berhasil dihapus.');
    }

    private function deleteFile(?string $path): void
    {
        if ($path) {
            Storage::disk(config('filesystems.media_disk', 'public'))->delete($path);
        }
    }
}

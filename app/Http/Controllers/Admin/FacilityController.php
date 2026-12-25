<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $facilities = Facility::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->whereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower($request->q).'%']);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('admin.facilities.create', ['facility' => new Facility(['is_active' => true])]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')
                ->store('facilities', config('filesystems.media_disk', 'public'));
        }
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;
        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }

        Facility::create($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        if ($request->hasFile('image')) {
            if ($facility->image_path) {
                Storage::disk(config('filesystems.media_disk', 'public'))->delete($facility->image_path);
            }
            $data['image_path'] = $request->file('image')
                ->store('facilities', config('filesystems.media_disk', 'public'));
        }
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : $facility->is_active;
        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }

        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        if ($facility->image_path) {
            Storage::disk(config('filesystems.media_disk', 'public'))->delete($facility->image_path);
        }
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}

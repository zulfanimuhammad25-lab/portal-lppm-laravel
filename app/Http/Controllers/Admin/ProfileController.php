<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use App\Models\InstitutionProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $profiles = InstitutionProfile::orderBy('id')->get();

        return view('admin.profile.edit', compact('profiles'));
    }

    public function update(ProfileRequest $request): RedirectResponse
    {
        $values = $request->input('values', []);
        $profiles = InstitutionProfile::orderBy('id')->get();
        $disk = config('filesystems.media_disk', 'public');

        foreach ($profiles as $profile) {
            if (array_key_exists($profile->key, $values)) {
                $profile->value = $values[$profile->key];
            }

            if ($request->hasFile("images.{$profile->key}")) {
                if ($profile->image_path) {
                    Storage::disk($disk)->delete($profile->image_path);
                }
                $profile->image_path = $request->file("images.{$profile->key}")->store('profile', $disk);
            }

            $profile->save();
        }

        return redirect()->route('admin.profile.edit')->with('success', 'Profil institusi berhasil diperbarui.');
    }
}

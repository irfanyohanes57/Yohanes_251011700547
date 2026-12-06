<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    public function index(): View
    {
        return view('admin.profiles.index', [
            'profiles' => CompanyProfile::orderBy('sort_order')->orderBy('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.profiles.form', [
            'profile'    => new CompanyProfile(['is_active' => true, 'sort_order' => 0]),
            'categories' => CompanyProfile::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = ImageUploader::store($request->file('image'), 'profiles');
        }

        CompanyProfile::create($data);

        return redirect()->route('admin.profiles.index')->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(CompanyProfile $profile): View
    {
        return view('admin.profiles.form', [
            'profile'    => $profile,
            'categories' => CompanyProfile::CATEGORIES,
        ]);
    }

    public function update(Request $request, CompanyProfile $profile): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            ImageUploader::delete($profile->image);
            $data['image'] = ImageUploader::store($request->file('image'), 'profiles');
        }

        $profile->update($data);

        return redirect()->route('admin.profiles.index')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(CompanyProfile $profile): RedirectResponse
    {
        ImageUploader::delete($profile->image);
        $profile->delete();

        return redirect()->route('admin.profiles.index')->with('success', 'Profil perusahaan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'      => ['required', 'string', 'max:100'],
            'category'   => ['required', Rule::in(CompanyProfile::CATEGORIES)],
            'content'    => ['required', 'string', 'min:10'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'image'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesFileUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHeroSliderRequest;
use App\Http\Requests\Admin\UpdateHeroSliderRequest;
use App\Models\HeroSlider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSliderController extends Controller
{
    use HandlesFileUploads;

    public function index(Request $request): View
    {
        $sliders = HeroSlider::query()
            ->orderBy('order')
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.hero-sliders.index', compact('sliders'));
    }

    public function create(): View
    {
        return view('admin.hero-sliders.create');
    }

    public function store(StoreHeroSliderRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);

        $data['image_path'] = $this->storeUploadedFile($image, 'hero-sliders');
        $data['is_active'] = $request->boolean('is_active');

        HeroSlider::create($data);

        return redirect()
            ->route('admin.hero-sliders.index')
            ->with('success', 'Hero slider berhasil ditambahkan.');
    }

    public function edit(HeroSlider $heroSlider): View
    {
        return view('admin.hero-sliders.edit', compact('heroSlider'));
    }

    public function update(UpdateHeroSliderRequest $request, HeroSlider $heroSlider): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);

        $data['is_active'] = $request->boolean('is_active');

        if ($image) {
            $this->deleteUploadedFile($heroSlider->image_path);
            $data['image_path'] = $this->storeUploadedFile($image, 'hero-sliders');
        }

        $heroSlider->update($data);

        return redirect()
            ->route('admin.hero-sliders.index')
            ->with('success', 'Hero slider berhasil diperbarui.');
    }

    public function destroy(HeroSlider $heroSlider): RedirectResponse
    {
        $this->deleteUploadedFile($heroSlider->image_path);
        $heroSlider->delete();

        return redirect()
            ->route('admin.hero-sliders.index')
            ->with('success', 'Hero slider berhasil dihapus.');
    }
}

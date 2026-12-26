<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesFileUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    use HandlesFileUploads;

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = $request->input('status', 'all');

        $announcements = Announcement::query()
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when($status !== 'all' && $status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('published_date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.announcements.index', compact('announcements', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.announcements.create');
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image'], $data['slug']);

        $data['slug'] = Announcement::generateUniqueSlug($data['title']);
        $data['image_path'] = $this->storeUploadedFile($image, 'announcements');

        Announcement::create($data);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image'], $data['slug']);

        $data['slug'] = Announcement::generateUniqueSlug($data['title'], $announcement->id);

        if ($image) {
            $this->deleteUploadedFile($announcement->image_path);
            $data['image_path'] = $this->storeUploadedFile($image, 'announcements');
        }

        $announcement->update($data);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $this->deleteUploadedFile($announcement->image_path);
        $announcement->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesFileUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLeaderGreetingRequest;
use App\Http\Requests\Admin\UpdateLeaderGreetingRequest;
use App\Models\LeaderGreeting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaderGreetingController extends Controller
{
    use HandlesFileUploads;

    public function index(Request $request): View
    {
        $greetings = LeaderGreeting::query()
            ->orderBy('name')
            ->paginate(15);

        return view('admin.leader-greetings.index', compact('greetings'));
    }

    public function create(): View
    {
        return view('admin.leader-greetings.create');
    }

    public function store(StoreLeaderGreetingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $photo = $request->file('photo');
        unset($data['photo']);

        $data['photo_path'] = $this->storeUploadedFile($photo, 'leader-greetings');

        LeaderGreeting::create($data);

        return redirect()
            ->route('admin.leader-greetings.index')
            ->with('success', 'Sambutan pimpinan berhasil ditambahkan.');
    }

    public function edit(LeaderGreeting $leaderGreeting): View
    {
        return view('admin.leader-greetings.edit', compact('leaderGreeting'));
    }

    public function update(UpdateLeaderGreetingRequest $request, LeaderGreeting $leaderGreeting): RedirectResponse
    {
        $data = $request->validated();
        $photo = $request->file('photo');
        unset($data['photo']);

        if ($photo) {
            $this->deleteUploadedFile($leaderGreeting->photo_path);
            $data['photo_path'] = $this->storeUploadedFile($photo, 'leader-greetings');
        }

        $leaderGreeting->update($data);

        return redirect()
            ->route('admin.leader-greetings.index')
            ->with('success', 'Sambutan pimpinan berhasil diperbarui.');
    }

    public function destroy(LeaderGreeting $leaderGreeting): RedirectResponse
    {
        $this->deleteUploadedFile($leaderGreeting->photo_path);
        $leaderGreeting->delete();

        return redirect()
            ->route('admin.leader-greetings.index')
            ->with('success', 'Sambutan pimpinan berhasil dihapus.');
    }
}

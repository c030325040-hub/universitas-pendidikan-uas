<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateVisionMissionRequest;
use App\Models\VisionMission;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VisionMissionController extends Controller
{
    public function edit(): View
    {
        $visionMission = VisionMission::query()->first();

        return view('admin.vision-missions.edit', compact('visionMission'));
    }

    public function update(UpdateVisionMissionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $visionMission = VisionMission::query()->first();

        if ($visionMission) {
            $visionMission->update($data);
        } else {
            VisionMission::create($data);
        }

        return redirect()
            ->route('admin.vision-missions.edit')
            ->with('success', 'Visi dan misi berhasil diperbarui.');
    }
}

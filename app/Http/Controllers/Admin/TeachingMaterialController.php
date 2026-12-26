<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesFileUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTeachingMaterialRequest;
use App\Http\Requests\Admin\UpdateTeachingMaterialRequest;
use App\Models\TeachingMaterial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeachingMaterialController extends Controller
{
    use HandlesFileUploads;

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $level = $request->input('level', 'all');
        $semester = $request->input('semester', 'all');
        $status = $request->input('status', 'all');

        $materials = TeachingMaterial::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('course_code', 'like', "%{$search}%")
                        ->orWhere('course_name', 'like', "%{$search}%")
                        ->orWhere('lecturer', 'like', "%{$search}%");
                });
            })
            ->when($level !== 'all' && $level !== '', fn ($q) => $q->where('level', $level))
            ->when($semester !== 'all' && $semester !== '', fn ($q) => $q->where('semester', $semester))
            ->when($status !== 'all' && $status !== '', fn ($q) => $q->where('status', $status))
            ->orderBy('course_code')
            ->paginate(15)
            ->withQueryString();

        return view('admin.teaching-materials.index', compact('materials', 'search', 'level', 'semester', 'status'));
    }

    public function create(): View
    {
        return view('admin.teaching-materials.create');
    }

    public function store(StoreTeachingMaterialRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $file = $request->file('file');
        unset($data['file']);

        $data['file_path'] = $this->storeUploadedFile($file, 'teaching-materials');

        TeachingMaterial::create($data);

        return redirect()
            ->route('admin.teaching-materials.index')
            ->with('success', 'Perangkat ajar berhasil ditambahkan.');
    }

    public function edit(TeachingMaterial $teachingMaterial): View
    {
        return view('admin.teaching-materials.edit', compact('teachingMaterial'));
    }

    public function update(UpdateTeachingMaterialRequest $request, TeachingMaterial $teachingMaterial): RedirectResponse
    {
        $data = $request->validated();
        $file = $request->file('file');
        unset($data['file']);

        if ($file) {
            $this->deleteUploadedFile($teachingMaterial->file_path);
            $data['file_path'] = $this->storeUploadedFile($file, 'teaching-materials');
        }

        $teachingMaterial->update($data);

        return redirect()
            ->route('admin.teaching-materials.index')
            ->with('success', 'Perangkat ajar berhasil diperbarui.');
    }

    public function destroy(TeachingMaterial $teachingMaterial): RedirectResponse
    {
        $this->deleteUploadedFile($teachingMaterial->file_path);
        $teachingMaterial->delete();

        return redirect()
            ->route('admin.teaching-materials.index')
            ->with('success', 'Perangkat ajar berhasil dihapus.');
    }
}

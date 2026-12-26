<?php

namespace App\Http\Controllers;

use App\Models\TeachingMaterial;
use App\Support\MediaUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeachingMaterialController extends Controller
{
    public function index(Request $request)
    {
        $query = TeachingMaterial::where('status', 'published');

        // Filter by search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('course_code', 'like', "%{$search}%")
                    ->orWhere('course_name', 'like', "%{$search}%")
                    ->orWhere('lecturer', 'like', "%{$search}%");
            });
        }

        // Filter by level
        if ($request->has('level') && $request->level != 'all') {
            $query->where('level', $request->level);
        }

        // Filter by semester
        if ($request->has('semester') && $request->semester != 'all') {
            $query->where('semester', $request->semester);
        }

        $materials = $query->orderBy('course_code')->paginate(10);

        return view('teaching-materials.index', compact('materials'));
    }

    public function download($id)
    {
        $material = TeachingMaterial::findOrFail($id);

        $path = $material->file_path;

        if (empty($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        $filename = $material->course_code.'-'.$material->course_name.'.pdf';
        $normalized = ltrim($path, '/');

        $disk = MediaUrl::disk();

        if (Storage::disk($disk)->exists($normalized)) {
            return Storage::disk($disk)->download($normalized, $filename);
        }

        if ($disk !== 'public' && Storage::disk('public')->exists($normalized)) {
            return Storage::disk('public')->download($normalized, $filename);
        }

        $publicPath = public_path($normalized);

        if (is_file($publicPath)) {
            return response()->download($publicPath, $filename);
        }

        abort(404, 'File tidak ditemukan.');
    }
}

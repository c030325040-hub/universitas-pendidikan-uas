<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TeachingMaterial;

class TeachingMaterialController extends Controller
{
    public function index(Request $request)
    {
        $query = TeachingMaterial::where('status', 'published');

        // Filter by search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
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
        
        $filePath = public_path($material->file_path);
        
        if (file_exists($filePath)) {
            return response()->download($filePath, $material->course_code . '-' . $material->course_name . '.pdf');
        }
        
        return redirect()->back()->with('error', 'File tidak ditemukan.');
    }
}

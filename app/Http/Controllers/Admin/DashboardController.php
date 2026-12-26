<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'teaching_materials' => TeachingMaterial::count(),
            'news' => News::count(),
            'announcements' => Announcement::count(),
            'study_programs' => StudyProgram::count(),
            'facilities' => Facility::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}

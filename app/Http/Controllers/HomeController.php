<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomeContent;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\News;
use App\Models\Facility;

class HomeController extends Controller
{
    public function index()
    {
        $homeContents = HomeContent::all()->keyBy('key');
        $studyPrograms = StudyProgram::take(3)->get();
        $teachingMaterials = TeachingMaterial::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();
        $news = News::where('status', 'published')
            ->orderBy('published_date', 'desc')
            ->take(3)
            ->get();
        $facilities = Facility::take(3)->get();

        return view('home', compact('homeContents', 'studyPrograms', 'teachingMaterials', 'news', 'facilities'));
    }
}

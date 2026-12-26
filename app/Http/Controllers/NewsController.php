<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::where('status', 'published')
            ->orderBy('published_date', 'desc')
            ->paginate(9);

        return view('news.index', compact('news'));
    }

    public function show($slug)
    {
        $newsItem = News::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $relatedNews = News::where('status', 'published')
            ->where('id', '!=', $newsItem->id)
            ->orderBy('published_date', 'desc')
            ->take(3)
            ->get();

        return view('news.show', compact('newsItem', 'relatedNews'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Article;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredPackages = Package::where('is_active', true)
            ->limit(6)
            ->get();
        
        $recentArticles = Article::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        return view('home', compact('featuredPackages', 'recentArticles'));
    }

    public function about(): View
    {
        return view('about');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        return view('articles.index', compact('articles'));
    }

    public function show($slug): View
    {
        $article = Article::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('articles.show', compact('article'));
    }

    public function create(): View
    {
        $this->authorize('isAdmin');
        return view('articles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('isAdmin');

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'featured_image' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('articles', 'public');
            $validated['featured_image'] = $path;
        }

        $validated['user_id'] = auth()->id();
        $validated['slug'] = \Str::slug($validated['title']);
        $validated['published_at'] = $validated['is_published'] ? now() : null;

        Article::create($validated);

        return redirect('articles')->with('success', 'Artikel berhasil dibuat');
    }

    public function edit($id): View
    {
        $this->authorize('isAdmin');
        $article = Article::findOrFail($id);
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $this->authorize('isAdmin');
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'featured_image' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('articles', 'public');
            $validated['featured_image'] = $path;
        }

        $validated['slug'] = \Str::slug($validated['title']);
        $validated['published_at'] = $validated['is_published'] ? now() : null;

        $article->update($validated);

        return redirect('articles')->with('success', 'Artikel berhasil diubah');
    }
}

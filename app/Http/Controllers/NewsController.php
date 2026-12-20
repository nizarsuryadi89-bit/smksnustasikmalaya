<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    /**
     * Display a paginated listing of published school news articles.
     */
    public function index(Request $request): View
    {
        $category = trim((string) $request->query('kategori', ''));
        $search = trim((string) $request->query('q', ''));

        $query = Article::query()
            ->published()
            ->with('author')
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        if ($category !== '' && array_key_exists($category, Article::CATEGORIES)) {
            $query->where('category', $category);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate(9)->withQueryString();

        return view('news.index', [
            'articles' => $articles,
            'categories' => Article::CATEGORIES,
            'activeCategory' => $category,
            'search' => $search,
        ]);
    }

    /**
     * Display a single news article (drafts are visible only to logged-in admins).
     */
    public function show(Request $request, Article $article): View
    {
        $isAdmin = $request->user()?->is_admin === true;

        $isPubliclyPublished = $article->is_published
            && $article->published_at !== null
            && $article->published_at->lte(now());

        if (! $isPubliclyPublished && ! $isAdmin) {
            abort(404);
        }

        if ($isPubliclyPublished) {
            $article->increment('views');
        }

        $article->loadMissing('author');

        $related = Article::query()
            ->published()
            ->whereKeyNot($article->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('news.show', [
            'article' => $article,
            'related' => $related,
            'isPreview' => ! $isPubliclyPublished && $isAdmin,
        ]);
    }
}

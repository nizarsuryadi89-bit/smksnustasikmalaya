<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Display the admin news management dashboard.
     */
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('q', ''));

        $query = Article::query()
            ->with('author')
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $summary = [
            'total' => Article::query()->count(),
            'published' => Article::query()->where('is_published', true)->count(),
            'draft' => Article::query()->where('is_published', false)->count(),
            'views' => (int) Article::query()->sum('views'),
        ];

        return view('admin.articles.index', [
            'articles' => $query->paginate(12)->withQueryString(),
            'summary' => $summary,
            'status' => $status,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new article.
     */
    public function create(): View
    {
        return view('admin.articles.form', [
            'article' => new Article(['category' => 'kegiatan', 'is_published' => true]),
            'categories' => Article::CATEGORIES,
            'isEdit' => false,
        ]);
    }

    /**
     * Store a newly created article in storage.
     */
    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $isPublished = $request->boolean('is_published');

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('news', 'public');
        }

        $excerpt = filled($validated['excerpt'] ?? null)
            ? trim((string) $validated['excerpt'])
            : Str::limit(trim(strip_tags($validated['content'])), 180);

        Article::query()->create([
            'user_id' => $request->user()?->id,
            'title' => $validated['title'],
            'slug' => Article::generateUniqueSlug($validated['title']),
            'category' => $validated['category'],
            'excerpt' => $excerpt,
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Berita berhasil ditambahkan.');
    }

    /**
     * Show the form for editing an existing article.
     */
    public function edit(Article $article): View
    {
        return view('admin.articles.form', [
            'article' => $article,
            'categories' => Article::CATEGORIES,
            'isEdit' => true,
        ]);
    }

    /**
     * Update an existing article in storage.
     */
    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        $validated = $request->validated();
        $isPublished = $request->boolean('is_published');

        $imagePath = $article->image_path;

        if ($request->boolean('remove_image') && $imagePath !== null) {
            $this->deleteStoredImage($imagePath);
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($imagePath);
            $imagePath = $request->file('image')->store('news', 'public');
        }

        $excerpt = filled($validated['excerpt'] ?? null)
            ? trim((string) $validated['excerpt'])
            : Str::limit(trim(strip_tags($validated['content'])), 180);

        $slug = $article->title === $validated['title']
            ? $article->slug
            : Article::generateUniqueSlug($validated['title'], $article->id);

        $publishedAt = $isPublished
            ? ($article->published_at ?? now())
            : null;

        $article->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'excerpt' => $excerpt,
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Berita berhasil diperbarui.');
    }

    /**
     * Toggle publish/draft status of an article.
     */
    public function togglePublish(Article $article): RedirectResponse
    {
        $nextState = ! $article->is_published;

        $article->update([
            'is_published' => $nextState,
            'published_at' => $nextState ? ($article->published_at ?? now()) : null,
        ]);

        return back()->with(
            'status',
            $nextState ? 'Berita berhasil dipublikasikan.' : 'Berita dipindahkan ke draft.',
        );
    }

    /**
     * Remove an article from storage.
     */
    public function destroy(Article $article): RedirectResponse
    {
        $this->deleteStoredImage($article->image_path);
        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Berita berhasil dihapus.');
    }

    /**
     * Safely delete an uploaded cover image from the public storage disk.
     */
    private function deleteStoredImage(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        if (Str::startsWith($path, ['http://', 'https://', 'images/'])) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}

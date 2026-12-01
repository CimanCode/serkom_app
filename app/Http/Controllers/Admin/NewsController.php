<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        $news = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.berita.index', compact('news'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'excerpt' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'content' => [
                'required',
                'string',
            ],
            'thumbnail' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'author' => [
                'nullable',
                'string',
                'max:100',
            ],
            'is_published' => [
                'nullable',
                'boolean',
            ],
        ]);

        $validated['slug'] = $this->generateUniqueSlug(
            $validated['title']
        );

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request
                ->file('thumbnail')
                ->store('news', 'public');
        }

        $validated['is_published'] = $request->boolean('is_published');

        if ($validated['is_published']) {
            $validated['published_at'] = now();
        }

        News::create($validated);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, News $berita)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'excerpt' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'content' => [
                'required',
                'string',
            ],
            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'author' => [
                'nullable',
                'string',
                'max:100',
            ],
            'is_published' => [
                'nullable',
                'boolean',
            ],
        ]);

        if ($berita->title !== $validated['title']) {
            $validated['slug'] = $this->generateUniqueSlug(
                $validated['title'],
                $berita->id
            );
        }

        if ($request->hasFile('thumbnail')) {

            if (
                $berita->thumbnail &&
                Storage::disk('public')->exists($berita->thumbnail)
            ) {
                Storage::disk('public')->delete($berita->thumbnail);
            }

            $validated['thumbnail'] = $request
                ->file('thumbnail')
                ->store('news', 'public');
        }

        $validated['is_published'] = $request->boolean('is_published');

        if ($validated['is_published']) {
            if (!$berita->published_at) {
                $validated['published_at'] = now();
            }
        } else {
            $validated['published_at'] = null;
        }

        $berita->update($validated);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $berita)
    {
        if (
            $berita->thumbnail &&
            Storage::disk('public')->exists($berita->thumbnail)
        ) {
            Storage::disk('public')->delete($berita->thumbnail);
        }

        $berita->delete();

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    public function togglePublish(News $berita)
    {
        if ($berita->is_published) {

            $berita->update([
                'is_published' => false,
                'published_at' => null,
            ]);

            $message = 'Berita berhasil disembunyikan.';
        } else {

            $berita->update([
                'is_published' => true,
                'published_at' => now(),
            ]);

            $message = 'Berita berhasil dipublikasikan.';
        }

        return back()->with('success', $message);
    }

    private function generateUniqueSlug(
        string $title,
        ?int $ignoreId = null
    ): string {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (
            News::where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}

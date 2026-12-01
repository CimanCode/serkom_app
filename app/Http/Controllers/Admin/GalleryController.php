<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('title', 'like', "%{$search}%");
        }

        $galleries = $query
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view(
            'admin.galeri.index',
            compact('galleries')
        );
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        $validated['image'] = $request
            ->file('image')
            ->store('gallery', 'public');

        $validated['is_active'] = $request->boolean('is_active');

        Gallery::create($validated);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Gallery $galeri)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        if ($request->hasFile('image')) {

            if (
                $galeri->image &&
                Storage::disk('public')->exists($galeri->image)
            ) {
                Storage::disk('public')->delete($galeri->image);
            }

            $validated['image'] = $request
                ->file('image')
                ->store('gallery', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $galeri->update($validated);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $galeri)
    {
        if (
            $galeri->image &&
            Storage::disk('public')->exists($galeri->image)
        ) {
            Storage::disk('public')->delete($galeri->image);
        }

        $galeri->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }

    public function toggleActive(Gallery $galeri)
    {
        $galeri->update([
            'is_active' => !$galeri->is_active,
        ]);

        return back()->with(
            'success',
            $galeri->is_active
                ? 'Foto berhasil diaktifkan.'
                : 'Foto berhasil dinonaktifkan.'
        );
    }
}

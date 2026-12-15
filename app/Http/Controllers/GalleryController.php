<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::with('movies')->latest()->paginate(15);
        return view('Admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        $movies = Movie::orderBy('title')->get();
        return view('Admin.gallery.create', compact('movies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'    => ['required', 'string', 'min:2', 'max:255'],
            'image'    => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
            'status'   => ['required', 'boolean'],
            'movies'   => ['nullable', 'array'],
            'movies.*' => ['integer', 'exists:movies,id'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('gallery/images', 'public');
        }

        $movies = $validated['movies'] ?? [];
        unset($validated['movies']);
        $gallery = Gallery::create($validated);
        $gallery->movies()->sync($movies);

        return redirect()->route('gallery.index')->with('status', 'تصویر گالری با موفقیت ایجاد شد.');
    }

    public function edit(Gallery $gallery)
    {
        $gallery->load('movies');
        $movies = Movie::orderBy('title')->get();

        return view('Admin.gallery.update', compact('gallery', 'movies'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title'    => ['required', 'string', 'min:2', 'max:255'],
            'image'    => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
            'status'   => ['required', 'boolean'],
            'movies'   => ['nullable', 'array'],
            'movies.*' => ['integer', 'exists:movies,id'],
        ]);

        if ($request->hasFile('image')) {
            if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
                Storage::disk('public')->delete($gallery->image);
            }
            $validated['image'] = $request->file('image')->store('gallery/images', 'public');
        }

        $movies = $validated['movies'] ?? [];
        unset($validated['movies']);

        $gallery->update($validated);
        $gallery->movies()->sync($movies);
        return redirect()->route('gallery.index')->with('status', 'گالری با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();
        return redirect()->route('gallery.index')->with('status', 'گالری با موفقیت حذف شد.');
    }
}

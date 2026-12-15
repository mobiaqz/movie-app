<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CollectionController extends Controller
{
    public function index()
    {
        $collections = Collection::with('movies')->latest()->paginate(15);
        return view('Admin.collection.index', compact('collections'));
    }

    public function create()
    {
        $movies = Movie::orderBy('title')->get();
        return view('Admin.collection.create', compact('movies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'    => ['required', 'string', 'min:2', 'max:255'],
            'image'    => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
            'movies'   => ['nullable', 'array'],
            'movies.*' => ['integer', 'exists:movies,id'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('collection/images', 'public');
        }

        $movies = $validated['movies'] ?? [];
        unset($validated['movies']);
        $collection = Collection::create($validated);
        $collection->movies()->sync($movies);
        return redirect()->route('collection.index')->with('status', 'کالکشن با موفقیت ایجاد شد.');
    }

    public function edit(Collection $collection)
    {
        $collection->load('movies');
        $movies = Movie::orderBy('title')->get();
        return view('Admin.collection.update', compact('collection', 'movies'));
    }

    public function update(Request $request, Collection $collection)
    {
        $validated = $request->validate([
            'title'    => ['required', 'string', 'min:2', 'max:255'],
            'image'    => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
            'movies'   => ['nullable', 'array'],
            'movies.*' => ['integer', 'exists:movies,id'],
        ]);

        if ($request->hasFile('image')) {
            if ($collection->image && Storage::disk('public')->exists($collection->image)) {
                Storage::disk('public')->delete($collection->image);
            }
            $validated['image'] = $request->file('image')->store('collection/images', 'public');
        }

        $movies = $validated['movies'] ?? [];
        unset($validated['movies']);
        $collection->update($validated);
        $collection->movies()->sync($movies);
        return redirect()->route('collection.index')->with('status', 'کالکشن با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Collection $collection)
    {
        if ($collection->image && Storage::disk('public')->exists($collection->image)) {
            Storage::disk('public')->delete($collection->image);
        }
        $collection->delete();
        return redirect()->route('collection.index')->with('status', 'کالکشن با موفقیت حذف شد.');
    }
}
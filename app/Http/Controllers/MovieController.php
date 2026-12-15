<?php

namespace App\Http\Controllers;

use App\Models\Cast;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Gallery;
use App\Models\Movie;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::with(['category', 'tags', 'collections', 'galleries', 'castMembers'])->withCount('ratings')->withAvg('ratings', 'rate')->latest()->paginate(15);
        $categories = Category::orderBy('name')->get();
        return view('Admin.movies.index', compact('movies', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        $collections = Collection::all();
        $galleries = Gallery::all();
        $castMembers = Cast::orderBy('full_name')->get();
        return view('Admin.movies.create', compact('categories', 'tags', 'collections', 'galleries', 'castMembers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => ['required', 'string', 'min:2', 'max:255'],
            'category_id'   => ['required', 'exists:categories,id'],
            'description'   => ['nullable', 'string'],
            'status'        => ['required', 'boolean'],
            'country'       => ['required', 'string', 'max:255'],
            'year'          => ['required', 'digits:4'],
            'imdb'          => ['nullable', 'integer', 'between:0,10'],
            'content'       => ['nullable', 'string'],
            'time'          => ['required', 'string', 'max:50'],
            'poster'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
            'tags'          => ['nullable', 'array'],
            'tags.*'        => ['integer', 'exists:tags,id'],
            'collections'   => ['nullable', 'array'],
            'collections.*' => ['integer', 'exists:collection,id'],
            'galleries'     => ['nullable', 'array'],
            'galleries.*'   => ['integer', 'exists:gallery,id'],
            'castMembers'   => ['nullable', 'array'],
            'castMembers.*' => ['integer', 'exists:cast,id'],
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('movies/posters', 'public');
        }

        $tags = $validated['tags'] ?? [];
        $collections = $validated['collections'] ?? [];
        $galleries = $validated['galleries'] ?? [];
        $castMembers = $validated['castMembers'] ?? [];
        unset($validated['tags'], $validated['collections'], $validated['galleries'], $validated['castMembers']);
        $movie = Movie::create($validated);
        $movie->tags()->sync($tags);
        $movie->collections()->sync($collections);
        $movie->galleries()->sync($galleries);
        $movie->castMembers()->sync($castMembers);
        return redirect()->route('movies.index')->with('status', 'فیلم با موفقیت ایجاد شد.');
    }

    public function edit(Movie $movie)
    {
        $movie->load(['tags', 'collections', 'galleries', 'castMembers']);
        $categories = Category::all();
        $tags = Tag::all();
        $collections = Collection::all();
        $galleries = Gallery::all();
        $castMembers = Cast::orderBy('full_name')->get();
        return view('Admin.movies.update', compact('movie', 'categories', 'tags', 'collections', 'galleries', 'castMembers'));
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title'         => ['required', 'string', 'min:2', 'max:255'],
            'category_id'   => ['required', 'exists:categories,id'],
            'description'   => ['nullable', 'string'],
            'status'        => ['required', 'boolean'],
            'country'       => ['required', 'string', 'max:255'],
            'year'          => ['required', 'digits:4'],
            'imdb'          => ['nullable', 'integer', 'between:0,10'],
            'content'       => ['nullable', 'string'],
            'time'          => ['required', 'string', 'max:50'],
            'poster'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
            'tags'          => ['nullable', 'array'],
            'tags.*'        => ['integer', 'exists:tags,id'],
            'collections'   => ['nullable', 'array'],
            'collections.*' => ['integer', 'exists:collection,id'],
            'galleries'     => ['nullable', 'array'],
            'galleries.*'   => ['integer', 'exists:gallery,id'],
            'castMembers'   => ['nullable', 'array'],
            'castMembers.*' => ['integer', 'exists:cast,id'],
        ]);

        if ($request->hasFile('poster')) {
            if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
                Storage::disk('public')->delete($movie->poster);
            }
            $validated['poster'] = $request->file('poster')->store('movies/posters', 'public');
        }

        $tags = $validated['tags'] ?? [];
        $collections = $validated['collections'] ?? [];
        $galleries = $validated['galleries'] ?? [];
        $castMembers = $validated['castMembers'] ?? [];
        unset($validated['tags'], $validated['collections'], $validated['galleries'], $validated['castMembers']);
        $movie->update($validated);
        $movie->tags()->sync($tags);
        $movie->collections()->sync($collections);
        $movie->galleries()->sync($galleries);
        $movie->castMembers()->sync($castMembers);
        return redirect()->route('movies.index')->with('status', 'فیلم با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Movie $movie)
    {
        if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
            Storage::disk('public')->delete($movie->poster);
        }
        $movie->delete();
        return redirect()->route('movies.index')->with('status', 'فیلم با موفقیت حذف شد.');
    }
}
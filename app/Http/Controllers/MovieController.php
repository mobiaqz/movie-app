<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::with('category')->withCount('ratings')->withAvg('ratings', 'rate')->latest()->paginate(15);
        $categories = Category::orderBy('name')->get();
        return view('Admin.movies.index', compact('movies', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('Admin.movies.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'min:2', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'boolean'],
            'country'     => ['required', 'string', 'max:255'],
            'year'        => ['required', 'digits:4'],
            'imdb'        => ['nullable', 'integer', 'between:0,10'],
            'content'     => ['nullable', 'string'],
            'time'        => ['required', 'string', 'max:50'],
            'poster'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
        ]);
        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('movies/posters', 'public');
        }
        Movie::create($validated);
        return redirect()->route('movies.index')->with('status', 'فیلم با موفقیت ایجاد شد.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Movie $movie)
    {
        $categories = Category::all();
        return view('Admin.movies.update', compact('movie', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'min:2', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'boolean'],
            'country'     => ['required', 'string', 'max:255'],
            'year'        => ['required', 'digits:4'],
            'imdb'        => ['nullable', 'integer', 'between:0,10'],
            'content'     => ['nullable', 'string'],
            'time'        => ['required', 'string', 'max:50'],
            'poster'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
        ]);

        if ($request->hasFile('poster')) {
            if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
                Storage::disk('public')->delete($movie->poster);
            }
            $validated['poster'] = $request->file('poster')->store('movies/posters', 'public');
        }
        $movie->update($validated);
        return redirect()->route('movies.index')->with('status', 'فیلم با موفقیت به‌روزرسانی شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie)
    {
        if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
            Storage::disk('public')->delete($movie->poster);
        }
        $movie->delete();
        return redirect()->route('movies.index')->with('status', 'فیلم با موفقیت حذف شد.');
    }
}

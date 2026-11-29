<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('movies')
            ->latest()
            ->paginate(15);

        return view('Admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('Admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'min:2', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'boolean'],
        ]);

        Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('status', 'دسته‌بندی با موفقیت ایجاد شد.');
    }

    public function edit(Category $category)
    {
        return view('Admin.categories.update', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'min:2', 'max:255', 'unique:categories,name,' . $category->id],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'boolean'],
        ]);

        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with('status', 'دسته‌بندی با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Category $category)
    {
        if ($category->movies()->count() > 0) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'این دسته‌بندی دارای فیلم است و قابل حذف نیست.');
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('status', 'دسته‌بندی با موفقیت حذف شد.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\CategoryNews;
use Illuminate\Http\Request;

class CategoryNewsController extends Controller
{
    public function index()
    {
        $categories = CategoryNews::withCount('news')
            ->latest()
            ->paginate(15);

        return view('Admin.category_news.index', compact('categories'));
    }

    public function create()
    {
        return view('Admin.category_news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'min:2', 'max:255', 'unique:category_news,title'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'boolean'],
        ]);

        CategoryNews::create($validated);

        return redirect()
            ->route('category_news.index')
            ->with('status', 'دسته‌بندی خبر با موفقیت ایجاد شد.');
    }

    public function edit(CategoryNews $categoryNews)
    {
        return view('Admin.category_news.update', ['category' => $categoryNews]);
    }

    public function update(Request $request, CategoryNews $categoryNews)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'min:2', 'max:255', 'unique:category_news,title,' . $categoryNews->id],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'boolean'],
        ]);

        $categoryNews->update($validated);

        return redirect()
            ->route('category_news.index')
            ->with('status', 'دسته‌بندی خبر با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(CategoryNews $categoryNews)
    {
        if ($categoryNews->news()->count() > 0) {
            return redirect()
                ->route('category_news.index')
                ->with('error', 'این دسته‌بندی دارای خبر است و قابل حذف نیست.');
        }

        $categoryNews->delete();

        return redirect()
            ->route('category_news.index')
            ->with('status', 'دسته‌بندی خبر با موفقیت حذف شد.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::latest()->paginate(15);

        return view('Admin.tags.index', compact('tags'));
    }

    public function create()
    {
        return view('Admin.tags.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => ['required', 'string', 'min:2', 'max:255', 'unique:tags,title'],
            'status' => ['required', 'boolean'],
        ]);

        Tag::create($validated);

        return redirect()
            ->route('tags.index')
            ->with('status', 'تگ با موفقیت ایجاد شد.');
    }

    public function edit(Tag $tag)
    {
        return view('Admin.tags.update', compact('tag'));
    }

    public function update(Request $request, Tag $tag)
    {
        $validated = $request->validate([
            'title'  => ['required', 'string', 'min:2', 'max:255', 'unique:tags,title,' . $tag->id],
            'status' => ['required', 'boolean'],
        ]);

        $tag->update($validated);

        return redirect()
            ->route('tags.index')
            ->with('status', 'تگ با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();

        return redirect()
            ->route('tags.index')
            ->with('status', 'تگ با موفقیت حذف شد.');
    }
}
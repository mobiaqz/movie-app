<?php

namespace App\Http\Controllers;

use App\Models\Cast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CastController extends Controller
{
    public function index()
    {
        $casts = Cast::latest()->paginate(15);

        return view('Admin.cast.index', compact('casts'));
    }

    public function create()
    {
        return view('Admin.cast.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'   => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string'],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
            'role'        => ['required', Rule::in(['actor', 'director'])],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('cast/images', 'public');
        }

        Cast::create($validated);

        return redirect()
            ->route('cast.index')
            ->with('status', 'بازیگر/کارگردان با موفقیت ایجاد شد.');
    }

    public function edit(Cast $cast)
    {
        return view('Admin.cast.update', compact('cast'));
    }

    public function update(Request $request, Cast $cast)
    {
        $validated = $request->validate([
            'full_name'   => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string'],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
            'role'        => ['required', Rule::in(['actor', 'director'])],
        ]);

        if ($request->hasFile('image')) {
            if ($cast->image && Storage::disk('public')->exists($cast->image)) {
                Storage::disk('public')->delete($cast->image);
            }
            $validated['image'] = $request->file('image')->store('cast/images', 'public');
        }

        $cast->update($validated);

        return redirect()
            ->route('cast.index')
            ->with('status', 'بازیگر/کارگردان با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Cast $cast)
    {
        if ($cast->image && Storage::disk('public')->exists($cast->image)) {
            Storage::disk('public')->delete($cast->image);
        }

        $cast->delete();

        return redirect()
            ->route('cast.index')
            ->with('status', 'بازیگر/کارگردان با موفقیت حذف شد.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::latest()->paginate(15);

        return view('Admin.settings.index', compact('settings'));
    }

    public function create()
    {
        return view('Admin.settings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'logo'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
            'phone'       => ['nullable', 'string', 'max:20'],
            'instagram'   => ['nullable', 'string', 'max:100'],
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('settings/logos', 'public');
        }

        Setting::create($validated);

        return redirect()
            ->route('settings.index')
            ->with('status', 'تنظیمات با موفقیت ایجاد شد.');
    }

    public function edit(Setting $setting)
    {
        return view('Admin.settings.update', compact('setting'));
    }

    public function update(Request $request, Setting $setting)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'logo'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:4096'],
            'phone'       => ['nullable', 'string', 'max:20'],
            'instagram'   => ['nullable', 'string', 'max:100'],
        ]);

        if ($request->hasFile('logo')) {
            if ($setting->logo && Storage::disk('public')->exists($setting->logo)) {
                Storage::disk('public')->delete($setting->logo);
            }
            $validated['logo'] = $request->file('logo')->store('settings/logos', 'public');
        }

        $setting->update($validated);

        return redirect()
            ->route('settings.index')
            ->with('status', 'تنظیمات با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Setting $setting)
    {
        if ($setting->logo && Storage::disk('public')->exists($setting->logo)) {
            Storage::disk('public')->delete($setting->logo);
        }

        $setting->delete();

        return redirect()
            ->route('settings.index')
            ->with('status', 'تنظیمات با موفقیت حذف شد.');
    }
}

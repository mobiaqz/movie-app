<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        $admins = Admin::latest()->paginate(15);

        return view('Admin.admins.index', compact('admins'));
    }

    public function create()
    {
        return view('Admin.admins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullname' => ['required', 'string', 'min:3', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'unique:admin,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'email'    => ['required', 'email', 'max:255', 'unique:admin,email'],
            'phone'    => ['nullable', 'string', 'max:20', 'unique:admin,phone'],
        ]);

        // پسورد hash می‌شه (اگر cast 'hashed' داری، این خط لازم نیست)
        $validated['password'] = Hash::make($validated['password']);

        Admin::create($validated);

        return redirect()
            ->route('admins.index')
            ->with('status', 'ادمین با موفقیت ایجاد شد.');
    }

    public function edit(Admin $admin)
    {
        return view('Admin.admins.update', compact('admin'));
    }

    public function update(Request $request, Admin $admin)
    {
        $validated = $request->validate([
            'fullname' => ['required', 'string', 'min:3', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'unique:admin,username,' . $admin->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'email'    => ['required', 'email', 'max:255', 'unique:admin,email,' . $admin->id],
            'phone'    => ['nullable', 'string', 'max:20', 'unique:admin,phone,' . $admin->id],
        ]);

        // پسورد فقط اگر پر شده باشه
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $admin->update($validated);

        return redirect()
            ->route('admins.index')
            ->with('status', 'اطلاعات ادمین با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Admin $admin)
    {
        // جلوگیری از حذف خود ادمین
        if (auth()->id() === $admin->id) {
            return redirect()
                ->route('admins.index')
                ->with('error', 'شما نمی‌توانید حساب خودتان را حذف کنید.');
        }

        $admin->delete();

        return redirect()
            ->route('admins.index')
            ->with('status', 'ادمین با موفقیت حذف شد.');
    }
}
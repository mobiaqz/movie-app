<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(15);
        return view('Admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('Admin.users.update', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);
        $user->update($validated);
        return redirect()->route('users.index')->with('status', 'اطلاعات کاربر با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')->with('error', 'شما نمی‌توانید حساب خودتان را حذف کنید.');
        }
        $user->delete();
        return redirect()->route('users.index')->with('status', 'کاربر با موفقیت حذف شد.');
    }
}
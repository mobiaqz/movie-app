<?php

namespace App\Http\Controllers;

use App\Models\Comment;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with(['user', 'movie'])
            ->latest()
            ->paginate(15);

        return view('Admin.comments.index', compact('comments'));
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return redirect()
            ->route('comments.index')
            ->with('status', 'نظر با موفقیت حذف شد.');
    }
}

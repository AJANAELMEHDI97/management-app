<?php

namespace App\Http\Controllers;

use App\Models\{Task, Comment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CommentController extends Controller
{
    public function store(Request $request, Task $task)
    {
        // Basic validation
        $data = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
            'file'    => ['nullable', 'file', 'max:4096'],
        ]);

        // Create the comment
        $comment = new Comment();
        $comment->user_id = auth()->id();
        $comment->task_id = $task->id;

        // Handle schema differences: some DBs have `content`, others `message`
        if (Schema::hasColumn('comments', 'content')) {
            $comment->content = $data['content'];
        }
        if (Schema::hasColumn('comments', 'message')) {
            $comment->message = $data['content'];
        }

        // Optional attachment path if the column exists
        if ($request->hasFile('file') && Schema::hasColumn('comments', 'attachment_path')) {
            $comment->attachment_path = $request->file('file')->store('comments', 'public');
        }

        $comment->save();

        // Back to the task page (Project activity feed will include this comment via ProjectController@show)
        return redirect()
            ->route('tasks.show', $task)
            ->with('ok', 'Comment added.');
    }
}

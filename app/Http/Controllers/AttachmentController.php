<?php

namespace App\Http\Controllers;

use App\Models\{Project, Task};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttachmentController extends Controller
{
    public function store(Request $r, Project $project, Task $task)
    {
        $this->authorize('view', $project);

        $r->validate([
            'file' => 'required|file|max:5120', // 5MB
        ]);

        $path = $r->file('file')->store('attachments', 'public');

        $task->attachments()->create([
            'path'         => $path,
            'original_name'=> $r->file('file')->getClientOriginalName(),
            'size'         => $r->file('file')->getSize(),
            'user_id'      => Auth::id(),
        ]);

        return back()->with('ok', 'File attached');
    }

    public function destroy(Project $project, Task $task, $attachmentId)
    {
        $this->authorize('manage', $project);

        $attachment = $task->attachments()->findOrFail($attachmentId);
        // optionally: Storage::disk('public')->delete($attachment->path);
        $attachment->delete();

        return back()->with('ok', 'Attachment removed');
    }
}

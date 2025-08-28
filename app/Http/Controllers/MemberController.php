<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

// Mailables
use App\Mail\WelcomeMemberMail;
use App\Mail\MemberCreatedNoticeMail;

class MemberController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();

        // You can edit this list any time
        $specialties = [
            'Developer PHP', 'Developer Java', 'Swift', 'NodeJS',
            'DevOps', 'System Administrator', 'Delivery Manager',
            'ETL', 'Project Director',
        ];

        return view('members.index', compact('users', 'specialties'));
    }

    public function store(Request $request)
    {
        // Only admins may create members
        abort_unless(auth()->user()?->isAdmin(), 403);

        $data = $request->validate([
            'name'                  => ['required', 'string', 'max:190'],
            'email'                 => ['required', 'email', 'max:190', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:6', 'confirmed'],
            'role'                  => ['required', 'in:admin,member'],
            'specialty'             => ['nullable', 'string', 'max:190'],
        ]);

        $user = User::create([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'password'   => Hash::make($data['password']),
            'role'       => $data['role'],
            'specialty'  => $data['specialty'] ?? null,
            'is_admin'   => $data['role'] === 'admin',
        ]);

        // Send emails (non-blocking if queue is configured; with sync it’s immediate)
        try {
            // Welcome email to the new member
            Mail::to($user->email)->queue(new WelcomeMemberMail($user));

            // Notice email to the creator (current logged in user)
            if (auth()->check()) {
                Mail::to(auth()->user()->email)->queue(new MemberCreatedNoticeMail($user, auth()->user()));
            }
        } catch (\Throwable $e) {
            Log::warning('Member create emails failed: '.$e->getMessage());
        }

        return back()->with('ok', 'Member created and emails queued.');
    }

    public function update(Request $request, User $user)
    {
        // Only admins may change roles/specialty
        abort_unless(auth()->user()?->isAdmin(), 403);

        $data = $request->validate([
            'role'      => ['required', 'in:admin,member'],
            'specialty' => ['nullable', 'string', 'max:190'],
        ]);

        $user->role      = $data['role'];
        $user->is_admin  = $data['role'] === 'admin';
        $user->specialty = $data['specialty'] ?? $user->specialty;
        $user->save();

        return back()->with('ok', 'Member updated.');
    }

    public function destroy(User $user)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        if ($user->id === auth()->id()) {
            return back()->with('info', 'You cannot delete yourself.');
        }

        $user->delete();

        return back()->with('ok', 'Member deleted.');
    }
}

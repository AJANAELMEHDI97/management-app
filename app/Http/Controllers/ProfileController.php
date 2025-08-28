<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        // Keep it simple: the view will use auth()->user()
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:190'],
            'birthday'  => ['nullable', 'date'],     // <-- important
            'password'  => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user = $request->user();

        $user->name     = $data['name'];
        $user->birthday = $data['birthday'] ?? null;

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return back()->with('ok', 'Profile updated.');
    }
}

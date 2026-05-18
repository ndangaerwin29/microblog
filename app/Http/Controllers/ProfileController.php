<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(User $user)
    {
        return view('profile.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'bio' => 'nullable|max:500',
            'avatar' => 'nullable|image'
        ]);

        if ($request->hasFile('avatar')) {

            $avatar = $request->file('avatar')
                ->store('avatars', 'public');

            $user->avatar = $avatar;
        }

        $user->bio = $request->bio;

        $user->save();

        return redirect('/profile/'.$user->id);
    }
}
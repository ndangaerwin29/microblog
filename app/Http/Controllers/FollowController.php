<?php

namespace App\Http\Controllers;

use App\Models\User;

class FollowController extends Controller
{
    public function follow(User $user)
    {
        auth()->user()
            ->following()
            ->syncWithoutDetaching($user->id);

        return back();
    }

    public function unfollow(User $user)
    {
        auth()->user()
            ->following()
            ->detach($user->id);

        return back();
    }
    public function users()
{
    $users = User::where('id', '!=', auth()->id())->get();

    return view('users.index', compact('users'));
}
}
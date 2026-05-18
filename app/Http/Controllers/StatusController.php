<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\Request;
use App\Models\Hashtag;
use App\Models\User;
use App\Notifications\MentionNotification;
class StatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $followingIds = auth()->user()
            ->following()
            ->pluck('users.id');

        $statuses = Status::whereIn('user_id', $followingIds)
            ->orWhere('user_id', auth()->id())
            ->latest()
            ->get();

        return view('statuses.index', compact('statuses'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|max:280'
        ]);

        $status = auth()->user()->statuses()->create([
            'content' => $request->content
        ]);

        preg_match_all('/#(\w+)/', $request->content, $matches);

        foreach ($matches[1] as $tag) {

            $hashtag = Hashtag::firstOrCreate([
                'name' => $tag
            ]);

            $status->hashtags()->attach($hashtag->id);
        }

        preg_match_all('/@(\w+)/', $request->content, $mentions);

        foreach ($mentions[1] as $username) {

            $user = User::where('name', $username)->first();

            if ($user) {

                $user->notify(new MentionNotification($status));
            }
        }

        return back();
    }
}
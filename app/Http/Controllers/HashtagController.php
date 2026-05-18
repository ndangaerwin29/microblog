<?php

namespace App\Http\Controllers;

use App\Models\Hashtag;

class HashtagController extends Controller
{
    public function show($tag)
    {
        $hashtag = Hashtag::where('name', $tag)->firstOrFail();

        $statuses = $hashtag->statuses()->latest()->get();

        return view('hashtags.show', compact('hashtag', 'statuses'));
    }
}
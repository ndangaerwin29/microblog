<?php

namespace App\Http\Controllers;

use App\Models\Status;

class LikeController extends Controller
{
    public function like(Status $status)
    {
        $status->likes()->firstOrCreate([
            'user_id' => auth()->id()
        ]);

        return back();
    }

    public function unlike(Status $status)
    {
        $status->likes()
            ->where('user_id', auth()->id())
            ->delete();

        return back();
    }
}
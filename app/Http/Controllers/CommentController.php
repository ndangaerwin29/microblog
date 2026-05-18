<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Status $status)
    {
        $request->validate([
            'content' => 'required'
        ]);

        $status->comments()->create([
            'content' => $request->content,
            'user_id' => auth()->id()
        ]);

        return back();
    }
}
<?php

namespace App\Notifications;

use App\Models\Status;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class MentionNotification extends Notification
{
    use Queueable;

    public $status;

    public function __construct(Status $status)
    {
        $this->status = $status;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => auth()->user()->name . ' vous a mentionné.',
            'status_id' => $this->status->id
        ];
    }
}
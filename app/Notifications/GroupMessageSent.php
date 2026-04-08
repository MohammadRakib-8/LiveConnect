<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
// use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class GroupMessageSent extends Notification implements ShouldBroadcast
{
    use Queueable;

    public $message;
    public $group;
    public $senderId;

    public function __construct($message, $group, $senderId)
    {
        $this->message = $message;
        $this->group = $group;
        $this->senderId = $senderId;
    }

    public function via($notifiable)
    {
        return ['broadcast'];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'group_id' => $this->group->id,
            'message_id' => $this->message->id,
            'sender_id' => $this->senderId,
            'type' => self::class, 
        ]);
    }
}
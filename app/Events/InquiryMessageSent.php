<?php

namespace App\Events;

use App\Models\InquiryMessage;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class InquiryMessageSent implements ShouldBroadcast
{
    use SerializesModels;

    public $message;

    public function __construct(InquiryMessage $message)
    {
        $this->message = $message->load('user');
    }

    public function broadcastOn()
    {
        return new PrivateChannel('inquiry.' . $this->message->inquiry_id);
    }
}

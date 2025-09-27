<?php
namespace App\Events;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class MessageSent implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;
    public $message;

    public function __construct($message) {
        $this->message = $message;
    }

    public function broadcastOn()
    {
        // broadcast to private channel for receiver
        return new Channel('user.'.$this->message->receiver_id);
    }

    public function broadcastWith() {
        return [
            'id' => $this->message->id,
            'sender_id' => $this->message->sender_id,
            'ciphertext' => $this->message->ciphertext,
            'iv' => $this->message->iv,
            'created_at' => $this->message->created_at,
        ];
    }
}

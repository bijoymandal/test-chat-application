<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageReceived implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public Message $message;
    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return
            new Channel('messages.channel');

    }
    public function broadcastWith(){
        return [
            'id'=>$this->message->id,
            'sender_id'=>$this->message->sender_id,
            'message'=>$this->message->message,
            'meta' => $this->message->meta,
            'created_at' => $this->message->created_at->toDateTimeString(),
            'processed' => $this->message->processed,
        ];
    }
    public function broadcastAs()
    {
        return 'message.received';
    }
}

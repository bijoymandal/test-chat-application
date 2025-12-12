<?php

namespace App\Jobs;

use App\Events\MessageReceived;
use App\Models\Message;
use Illuminate\Support\Str;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Egulias\EmailValidator\MessageIDParser;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ProcessMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $messageId;
    /**
     * Create a new job instance.
     */
    public function __construct(int $messageId)
    {
        $this->messageId = $messageId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $message = Message::find($this->messageId);
        if(!$message) return;
        $sanitized = trim(strip_tags($message->body));
        $meta = [
            'processed_at' => now()->toDateTimeString(),
            'slug' => Str::slug(substr($sanitized, 0, 50)),

        ];
        $message->update([
            'message' => $sanitized,
            'meta' => $meta,
            'processed' => true,
        ]);
        broadcast(new MessageReceived($message))->toOthers();
    }
}
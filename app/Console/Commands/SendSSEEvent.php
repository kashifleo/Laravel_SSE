<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SendSSEEvent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sse:send {message}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test SSE event';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $message = $this->argument('message');
        $data = [
            'message' => $message,
            'timestamp' => now()->toIso8601String(),
        ];

        // Ensure we are keying effectively for the queue popping mechanism
        // For the queue pop implementation:
        Cache::put('sse_queue', $data, 10);

        $this->info("Event sent: $message");
    }
}

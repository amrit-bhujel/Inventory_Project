<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessOrder implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    protected $order;

    public function __construct(\App\Models\Order $order)
    {
        $this->order = $order;
    }

    public function handle(): void
    {
        // Mocking logic for background processing
        \Illuminate\Support\Facades\Log::info("Processing Order ID: {$this->order->id}");
        
        // Simulate some process like generating invoice or notifying customer
        sleep(2);

        \Illuminate\Support\Facades\Log::info("Order ID: {$this->order->id} processed successfully.");
    }
}

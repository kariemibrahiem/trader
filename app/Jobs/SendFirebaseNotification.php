<?php

namespace App\Jobs;

use App\Traits\FirebaseNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendFirebaseNotification implements ShouldQueue
{
    use Queueable , Dispatchable , InteractsWithQueue , SerializesModels , FirebaseNotification;

    /**
     * Create a new job instance.
     */
    public function __construct(protected array $data , protected $userId)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->sendFcm($this->data , $this->userId);
    }
}

<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Password;

class SendEmailJob implements ShouldQueue
{
    use Queueable;
    public string $email;

    /**
     * Create a new job instance.
     */
    public function __construct(string $email)
    {
        $this->email=$email;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $status = Password::sendResetLink([
            'email' => $this->email, // harus array
        ]);
    }
}

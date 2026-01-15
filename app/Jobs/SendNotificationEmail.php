<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Order;
use Illuminate\Bus\Queueable;

use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use App\Mail\SendOrderNotificationEmail;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Mail\SendNotificationEmail as MailSendNotificationEmail;

class SendNotificationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $user;
    public $order;
    /**
     * Create a new job instance.
     */
    public function __construct(User $user,Order $order)
    {
        //
        $this->user = $user;
        $this->order = $order;
    }

    /**
     * Execute the job.
     */

    public function handle(): void
    {
        //
         Mail::to($this->user->email)->send(new SendOrderNotificationEmail($this->user,$this->order));
    }
}

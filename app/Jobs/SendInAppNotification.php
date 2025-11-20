<?php


namespace App\Jobs;

use App\Contracts\Notifications\InAppNotificationInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;


class SendInAppNotification implements ShouldQueue
{
   use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


   /**
    * Create a new job instance.
    */
    public function __construct(
       public string $userId,
       public string $message,
       public array $data = []
   ) {}


   /**
    * Execute the job.
    */
   public function handle(InAppNotificationInterface $notificationService): void
   {
       if ($notificationService->canSend()) {
           $notificationService->sendToUser($this->userId, $this->message, $this->data);
       }
   }
}



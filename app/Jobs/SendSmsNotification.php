<?php


namespace App\Jobs;


use App\Contracts\Notifications\SmsServiceInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;


class SendSmsNotification implements ShouldQueue
{
   use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


   /**
    * Create a new job instance.
    */
   public function __construct(
       public string $to,
       public string $message,
       public array $data = []
   ) {}


   /**
    * Execute the job.
    */
   public function handle(SmsServiceInterface $twilioSmsService): void
   {
       if ($twilioSmsService->canSend()) {
           $twilioSmsService->send($this->to, $this->message, $this->data);
       }
   }
}

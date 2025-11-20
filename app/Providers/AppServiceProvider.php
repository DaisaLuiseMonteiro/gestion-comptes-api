<?php


namespace App\Providers;


use App\Contracts\Notifications\EmailServiceInterface;
use App\Contracts\Notifications\SmsServiceInterface;
use App\Contracts\Services\ClientServiceInterface;
use App\Contracts\Services\CompteServiceInterface;
use App\Contracts\Services\UserServiceInterface;
use App\Models\Compte;
use App\Observers\Compte\CompteObserver;
use App\Services\ClientService;
use App\Services\CompteService;
use App\Services\Email\EmailService;
use App\Services\Sms\TwilioSmsService;
use App\Services\UserService;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
   /**
    * Register any application services.
    */
   public function register(): void
   {
       // Enregistrer les services avec leurs interfaces
       $this->app->singleton(UserServiceInterface::class, UserService::class);
       $this->app->singleton(ClientServiceInterface::class, ClientService::class);
      
       // Services de notification
       $this->app->singleton(EmailServiceInterface::class, EmailService::class);
       $this->app->singleton(SmsServiceInterface::class, TwilioSmsService::class);
      
       // Enregistrer CompteService directement
       $this->app->singleton(CompteServiceInterface::class, function ($app) {
           return new CompteService(
               $app->make(ClientServiceInterface::class)
           );
       });
   }    /**
    * Bootstrap any application services.
    */
   public function boot(): void
   {
       // Observers can be registered here if needed
       Compte::observe(CompteObserver::class);
   }
}

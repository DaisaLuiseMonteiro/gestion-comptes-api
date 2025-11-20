<?php


namespace App\Observers\Compte;


use App\Models\Compte;


class CompteObserver
{
   /**
    * Handle the Compte "created" event.
    */
   public function created(Compte $compte): void
   {
       //
   }


   /**
    * Handle the Compte "creating" event.
    */
   public function creating(Compte $compte): void
   {
       // generate UUID for primary key
       if (empty($compte->id)) {
           $compte->id = (string) \Illuminate\Support\Str::uuid();
       }


       // generate account number if not provided
       if (empty($compte->numero_compte)) {
           // Example: CPT-2025-XXXXX
           $compte->numero_compte = 'CPT-' . date('Y') . '-' . strtoupper(\Illuminate\Support\Str::random(6));
       }
   }


   /**
    * Handle the Compte "updated" event.
    */
   public function updated(Compte $compte): void
   {
       //
   }


   /**
    * Handle the Compte "deleted" event.
    */
   public function deleted(Compte $compte): void
   {
       //
   }


   /**
    * Handle the Compte "restored" event.
    */
   public function restored(Compte $compte): void
   {
       //
   }


   /**
    * Handle the Compte "force deleted" event.
    */
   public function forceDeleted(Compte $compte): void
   {
       //
   }
}

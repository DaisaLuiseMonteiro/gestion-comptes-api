<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Client extends Model
{
   use HasFactory;


   public $incrementing = false;
   protected $keyType = 'string';


    /** 🔗 Relation polymorphe inverse */
   public function user()
   {
       return $this->morphOne(User::class, 'authenticatable');
   }


   public function comptes()
   {
       return $this->hasMany(Compte::class);
   }




   protected $fillable = [
       'nom',
       'prenom',
       'date_naissance',
       'adresse',
       'telephone',
       'cni'
   ];


   protected static function boot()
   {
       parent::boot();


       static::creating(function ($client) {
           if (empty($client->id)) {
               $client->id = (string) Str::uuid();
           }
       });
   }




 
}

<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Transaction extends Model
{
   use HasFactory;


   public $incrementing = false;
   protected $keyType = 'string';


    protected static function boot()
   {
       parent::boot();


       // Generate UUID for primary key
       static::creating(function ($model) {
           if (empty($model->id)) {
               $model->id = (string) Str::uuid();
           }
       });


       static::creating(function ($model) {
           if (empty($model->reference)) {
               // Exemple : TXN-2025-XXXXX
               $model->reference = 'TXN-' . date('Y') . '-' . strtoupper(Str::random(6));
           }
       });
   }


   public function compte()
   {
       return $this->belongsTo(Compte::class);
   }


   protected $fillable = [
       'compte_id',
       'type_transaction',
       'montant',
       'description',
       'date_transaction',
       'devise',
   ];


   protected $casts = [
       'date_transaction' => 'datetime',
       'montant' => 'decimal:2',
   ];


}

<?php


namespace App\Services;


use App\Contracts\Services\UserServiceInterface;
use App\Models\User;
use App\Models\Client;
use Illuminate\Support\Str;


class UserService implements UserServiceInterface
{
   /**
    * Trouver un utilisateur par email
    */
   public function findByEmail(string $email): ?User
   {
       return User::with('authenticatable')->where('email', $email)->first();
   }


   /**
    * Créer un compte utilisateur pour un client
    */
   public function createUserForClient(Client $client, string $email, string $password, string $verificationCode): User
   {
       return User::create([
           'id' => Str::uuid()->toString(),
           'email' => $email,
           'password' => bcrypt($password),
           'verification_code' => $verificationCode,
           'code_expires_at' => now()->addHours(24),
           'authenticatable_type' => Client::class,
           'authenticatable_id' => $client->id,
       ]);
   }


   /**
    * Générer un mot de passe temporaire
    */
   public function generateTemporaryPassword(): string
   {
       return Str::random(10);
   }


   /**
    * Générer un code de vérification SMS (6 chiffres)
    */
   public function generateVerificationCode(): string
   {
       return str_pad((string) rand(0, 999999), 6, '0', STR_PAD_LEFT);
   }
}



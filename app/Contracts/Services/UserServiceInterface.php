<?php


namespace App\Contracts\Services;


use App\Models\User;
use App\Models\Client;


interface UserServiceInterface
{
   /**
    * Trouver un utilisateur par email
    *
    * @param string $email
    * @return User|null
    */
   public function findByEmail(string $email): ?User;


   /**
    * Créer un compte utilisateur pour un client
    *
    * @param Client $client
    * @param string $email
    * @param string $password Mot de passe en clair
    * @param string $verificationCode Code de vérification SMS
    * @return User
    */
   public function createUserForClient(Client $client, string $email, string $password, string $verificationCode): User;


   /**
    * Générer un mot de passe temporaire
    *
    * @return string
    */
   public function generateTemporaryPassword(): string;


   /**
    * Générer un code de vérification SMS
    *
    * @return string
    */
   public function generateVerificationCode(): string;
}

<?php


namespace App\Contracts\Services;


use App\Models\Compte;
use App\Models\Client;


interface CompteServiceInterface
{
   /**
    * Créer un nouveau compte bancaire avec gestion du client
    *
    * @param array $data Données du compte et du client
    * @return array ['compte' => Compte, 'client' => Client, 'isNewClient' => bool, 'password' => ?string, 'code' => ?string]
    */
   public function createCompte(array $data): array;


   /**
    * Créer un compte bancaire pour un client existant
    *
    * @param Client $client
    * @param array $compteData
    * @return Compte
    */
   public function createCompteForClient(Client $client, array $compteData): Compte;


   /**
    * Générer un numéro de compte unique
    *
    * @return string
    */
   public function generateAccountNumber(): string;


   /**
    * Calculer le solde actuel d'un compte
    *
    * @param Compte $compte
    * @return float
    */
   public function calculerSolde(Compte $compte): float;


   /**
    * Récupérer tous les comptes avec filtres et pagination
    *
    * @param array $queryParams
    * @return mixed
    */
   public function getAllComptes(array $queryParams = []);
}

<?php


namespace App\Contracts\Services;


use App\Models\Client;


interface ClientServiceInterface
{
   /**
    * Trouver ou créer un client selon les données fournies
    *
    * @param array $clientData Données du client
    * @return array ['client' => Client, 'isNew' => bool, 'password' => ?string, 'code' => ?string]
    */
   public function findOrCreateClient(array $clientData): array;


   /**
    * Trouver un client existant par ID
    *
    * @param string $clientId
    * @return Client
    * @throws \Exception Si le client n'est pas trouvé
    */
   public function findClientById(string $clientId): Client;


   /**
    * Trouver un client existant par email, téléphone ou CNI
    *
    * @param array $clientData
    * @return Client|null
    */
   public function findExistingClient(array $clientData): ?Client;


   /**
    * Créer un nouveau client avec son compte utilisateur
    *
    * @param array $clientData
    * @return array ['client' => Client, 'password' => string, 'code' => string]
    */
   public function createClientWithUser(array $clientData): array;
}

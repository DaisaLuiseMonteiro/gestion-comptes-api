<?php


namespace App\Services;


use App\Contracts\Services\ClientServiceInterface;
use App\Contracts\Services\UserServiceInterface;
use App\Models\Client;
use App\Models\User;


class ClientService implements ClientServiceInterface
{
   public function __construct(
       private UserServiceInterface $userService
   ) {}


   /**
    * Trouver ou créer un client selon les données fournies
    */
   public function findOrCreateClient(array $clientData): array
   {
       // Si un ID client est fourni, l'utiliser
       if (isset($clientData['id']) && !empty($clientData['id'])) {
           $client = $this->findClientById($clientData['id']);
           return [
               'client' => $client,
               'isNew' => false,
               'password' => null,
               'code' => null,
           ];
       }


       // Chercher d'abord par email
       $existingUser = $this->userService->findByEmail($clientData['email']);


       if ($existingUser) {
           // Vérifier que l'utilisateur est bien un client
           if (!$existingUser->authenticatable instanceof Client) {
               throw new \Exception('Utilisateur trouvé mais n\'est pas un client');
           }


           return [
               'client' => $existingUser->authenticatable,
               'isNew' => false,
               'password' => null,
               'code' => null,
           ];
       }


       // Chercher un client existant par téléphone ou CNI
       $existingClient = $this->findExistingClient($clientData);


       if ($existingClient) {
           if (!$existingClient->user) {
               throw new \Exception('Client existant sans compte utilisateur associé');
           }


           return [
               'client' => $existingClient,
               'isNew' => false,
               'password' => null,
               'code' => null,
           ];
       }


       // Créer un nouveau client
       return $this->createClientWithUser($clientData);
   }


   /**
    * Trouver un client existant par ID
    */
   public function findClientById(string $clientId): Client
   {
       $client = Client::with('user')->find($clientId);


       if (!$client) {
           throw new \Exception('Client spécifié non trouvé');
       }


       if (!$client->user) {
           throw new \Exception('Client sans compte utilisateur associé');
       }


       return $client;
   }


   /**
    * Trouver un client existant par téléphone ou CNI
    */
   public function findExistingClient(array $clientData): ?Client
   {
       return Client::with('user')
           ->where('telephone', $clientData['telephone'])
           ->orWhere('cni', $clientData['nci'] ?? null)
           ->first();
   }


   /**
    * Créer un nouveau client avec son compte utilisateur
    */
   public function createClientWithUser(array $clientData): array
   {
       // Générer mot de passe et code de vérification
       $password = $this->userService->generateTemporaryPassword();
       $code = $this->userService->generateVerificationCode();


       // Extraire nom et prénom du titulaire
       $nomComplet = explode(' ', $clientData['titulaire'], 2);
       $nom = $nomComplet[0] ?? $clientData['titulaire'];
       $prenom = $nomComplet[1] ?? '';


       // Créer le client
       $client = Client::create([
           'nom' => $nom,
           'prenom' => $prenom,
           'telephone' => $clientData['telephone'],
           'adresse' => $clientData['adresse'] ?? null,
           'cni' => $clientData['nci'] ?? null,
       ]);


       // Créer l'utilisateur associé
       $this->userService->createUserForClient($client, $clientData['email'], $password, $code);


       // Recharger la relation user
       $client->load('user');


       return [
           'client' => $client,
           'isNew' => true,
           'password' => $password,
           'code' => $code,
       ];
   }
}

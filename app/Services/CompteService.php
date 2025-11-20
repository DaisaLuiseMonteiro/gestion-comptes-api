<?php


namespace App\Services;


use App\Contracts\Services\CompteServiceInterface;
use App\Contracts\Services\ClientServiceInterface;
use App\Models\Compte;
use App\Models\Client;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class CompteService implements CompteServiceInterface
{
   public function __construct(
       private ClientServiceInterface $clientService
   ) {}


   /**
    * Calculer le solde actuel d'un compte
    */
   public function calculerSolde(Compte $compte): float
   {
       $depotTotal = $compte->transactions()
           ->where('type_transaction', 'depot')
           ->sum('montant');


       $retraitTotal = $compte->transactions()
           ->where('type_transaction', 'retrait')
           ->sum('montant');


       $virementTotal = $compte->transactions()
           ->where('type_transaction', 'virement')
           ->sum('montant');


       $fraisTotal = $compte->transactions()
           ->where('type_transaction', 'frais')
           ->sum('montant');


       return $compte->solde_initial + $depotTotal - $retraitTotal - $virementTotal - $fraisTotal;
   }


   /**
    * Récupérer tous les comptes avec filtres et pagination
    */
   public function getAllComptes($queryParams = [])
   {
       return Compte::with(['transactions'])
           ->search($queryParams['search'] ?? null)
           ->filterByType($queryParams['type'] ?? null)
           ->sortAndOrder($queryParams['sort'] ?? null, $queryParams['order'] ?? null)
           ->paginatePageAndLimit($queryParams['page'] ?? 1, $queryParams['limit'] ?? 10);
   }


   /**
    * Créer un nouveau compte bancaire avec gestion du client
    */
   public function createCompte(array $data): array
   {
       $client = null;
       $compte = null;
       $isNewClient = false;
       $password = null;
       $code = null;


       DB::transaction(function () use ($data, &$client, &$compte, &$isNewClient, &$password, &$code) {
           // Déléguer la gestion du client au ClientService
           $clientResult = $this->clientService->findOrCreateClient($data['client']);


           $client = $clientResult['client'];
           $isNewClient = $clientResult['isNew'];
           $password = $clientResult['password'];
           $code = $clientResult['code'];


           // Créer le compte bancaire
           $compte = $this->createCompteForClient($client, $data);
       });


       return [
           'compte' => $compte,
           'client' => $client,
           'isNewClient' => $isNewClient,
           'password' => $password,
           'code' => $code,
       ];
   }


   /**
    * Créer un compte bancaire pour un client existant
    */
   public function createCompteForClient(Client $client, array $compteData): Compte
   {
       return Compte::create([
           'client_id' => $client->id,
           'numero_compte' => $this->generateAccountNumber(),
           'titulaire' => $client->nom . ' ' . $client->prenom,
           'type_compte' => $compteData['typeCompte'] ?? $compteData['type_compte'] ?? 'epargne',
           'solde_initial' => $compteData['soldeInitial'] ?? $compteData['solde_initial'] ?? 0,
           'devise' => $compteData['devise'] ?? 'FCFA',
           'statut' => 'actif',
           'date_creation' => now(),
           'metadonnees' => [
               'derniere_modification' => now(),
               'version' => 1,
           ],
       ]);
   }


   /**
    * Générer un numéro de compte unique
    */
   public function generateAccountNumber(): string
   {
       do {
           $numeroCompte = 'CPT' . now()->format('y') . rand(100000, 999999);
       } while (Compte::where('numero_compte', $numeroCompte)->exists());


       return $numeroCompte;
   }
}

<?php


namespace App\Http\Controllers\Api\V1;

use App\Dtos\ClientNotificationData;
use App\Events\AccountCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Compte\StoreCompteRequest;
use App\Http\Resources\CompteResource;
use App\Services\CompteService;
use App\Traits\RestResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;




/**
* @OA\Tag(
*     name="Comptes",
*     description="API Endpoints pour la gestion des comptes bancaires"
* )
*/
class CompteController extends Controller{
// use le trait avec ->
    use RestResponse;

   protected $compteService;


   public function __construct(CompteService $compteService)
   {
       $this->compteService = $compteService;
   }
   /**
    * Display a listing of the resource.
    */
//    public function index(Request $request)
    // lndex avant trait
//    {
//        try {
//            Log::info('Fetching all comptes with filters: ', $request->all());
//            $queryParams = $request->query();


//            // Utilisation du service pour obtenir tous les comptes
//            $comptes = $this->compteService->getAllComptes($queryParams);


//            return CompteResource::collection($comptes);
          
//        } catch (\Exception $e) {
//            Log::error('Error fetching comptes: ' . $e->getMessage());
//            return response()->json(['error' => 'An error occurred while fetching comptes.'], 500);
//        }
//    }
/**
    * @OA\Post(
    *     path="/api/v1/comptes",
    *     operationId="createCompte",
    *     tags={"Comptes"},
    *     summary="Créer un nouveau compte bancaire",
    *     description="Crée un nouveau compte bancaire avec ou sans client existant",
    *     @OA\RequestBody(
    *         required=true,
    *         description="Données du compte et du client",
    *         @OA\JsonContent(
    *             required={"typeCompte", "soldeInitial", "devise", "client"},
    *             @OA\Property(property="typeCompte", type="string", enum={"epargne", "cheque"}, example="epargne", description="Type de compte bancaire"),
    *             @OA\Property(property="soldeInitial", type="number", format="float", example=100000, description="Solde initial du compte"),
    *             @OA\Property(property="devise", type="string", example="FCFA", description="Devise du compte (XOF, FCFA, EUR, USD)"),
    *             @OA\Property(
    *                 property="client",
    *                 type="object",
    *                 required={"titulaire", "email", "telephone"},
    *                 description="Informations du client (nouveau ou existant)",
    *                 @OA\Property(property="id", type="string", format="uuid", example=null, description="ID du client existant (null pour créer un nouveau client)"),
    *                 @OA\Property(property="titulaire", type="string", example="John Doe", description="Nom complet du titulaire"),
    *                 @OA\Property(property="nci", type="string", example="1234199900890", description="Numéro CNI (13 caractères)"),
    *                 @OA\Property(property="email", type="string", format="email", example="john.doe@example.com", description="Adresse email du client"),
    *                 @OA\Property(property="telephone", type="string", example="+221771234567", description="Numéro de téléphone (format international)"),
    *                 @OA\Property(property="adresse", type="string", example="Dakar, Sénégal", description="Adresse du client")
    *             )
    *         )
    *     ),
    *     @OA\Response(
    *         response=201,
    *         description="Compte créé avec succès",
    *         @OA\JsonContent(
    *             @OA\Property(property="success", type="boolean", example=true),
    *             @OA\Property(property="message", type="string", example="Compte créé avec succès."),
    *             @OA\Property(property="data", ref="#/components/schemas/Compte")
    *         )
    *     ),
    *     @OA\Response(
    *         response=400,
    *         description="Données invalides",
    *         @OA\JsonContent(
    *             @OA\Property(property="success", type="boolean", example=false),
    *             @OA\Property(property="message", type="string", example="Les données fournies sont invalides."),
    *             @OA\Property(property="errors", type="object")
    *         )
    *     ),
    *     @OA\Response(response=500, description="Erreur interne du serveur")
    * )
    *
    * Store a newly created resource in storage.
    */ public function store(StoreCompteRequest $request)
   {
       try {
           Log::info('Creating a new compte with data: ', $request->all());


           $compteData = $request->validated();


           // Utilisation du service pour créer un nouveau compte (gestion client déléguée)
           $result = $this->compteService->createCompte($compteData);


           $compte = $result['compte'];
           $client = $result['client'];
           $isNewClient = $result['isNewClient'];
           $password = $result['password'];
           $code = $result['code'];


           // Envoyer les notifications uniquement pour les nouveaux clients
           if ($isNewClient && $password && $code) {
               $clientNotificationData = ClientNotificationData::fromClientAndFormData(
                   $client,
                   $compteData['client'],
                   $password,
                   $code,
                   $compte->numero_compte
               );


               // Déclencher l'événement de notification
               event(new AccountCreated($clientNotificationData));
           }


           return $this->successResponse(
               new CompteResource($compte),
               'Compte créé avec succès.',
               null,
               null,
               Response::HTTP_CREATED
           );
       } catch (\Exception $e) {
           Log::error('Error creating compte: ' . $e->getMessage());


           return $this->errorResponse(
               'Une erreur est survenue lors de la création du compte: ' . $e->getMessage(),
               Response::HTTP_INTERNAL_SERVER_ERROR
           );
       }
   }







   /**
    * Display the specified resource.
    */
   public function show(string $id)
   {
       //
   }


   /**
    * Update the specified resource in storage.
    */
   public function update(Request $request, string $id)
   {
       //
   }


   /**
    * Remove the specified resource from storage.
    */
   public function destroy(string $id)
   {
       //
   }
}

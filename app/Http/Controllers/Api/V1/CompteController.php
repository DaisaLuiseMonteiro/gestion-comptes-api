<?php


namespace App\Http\Controllers\Api\V1;


use App\Http\Controllers\Controller;
use App\Http\Resources\CompteResource;
use App\Services\CompteService;
use App\Traits\RestResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;


class CompteController extends Controller
{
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
 public function index(Request $request)
   {
       try {
           Log::info('Fetching all comptes with filters: ', $request->all());
           $queryParams = $request->query();


           // Utilisation du service pour obtenir tous les comptes
           $comptes = $this->compteService->getAllComptes($queryParams);


           return $this->successResponse(
               CompteResource::collection($comptes),
               'Comptes recupérés avec succès.',
               $this->paginatedData($comptes),
               $this->getLinksData($comptes)
           );
       } catch (\Exception $e) {
           Log::error('Error fetching comptes: ' . $e->getMessage());


           return $this->errorResponse('An error occurred while fetching comptes.', Response::HTTP_INTERNAL_SERVER_ERROR);
       }
   }




   /**
    * Store a newly created resource in storage.
    */
   public function store(Request $request)
   {
       //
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

<?php


namespace App\Http\Resources;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class CompteResource extends JsonResource
{
   /**
    * Transform the resource into an array.
    *
    * @return array<string, mixed>
    */
   public function toArray(Request $request): array
   {
       return [
           'id' => $this->id,
           'titulaire' => $this->titulaire,
           'numero_compte' => $this->numero_compte,
           'solde_initial' => $this->solde_initial,
           'devise' => $this->devise,
           'solde' => $this->solde,
           'statut' => $this->statut,
           'date_creation' => $this->date_creation,
           'client_id' => $this->client_id,
           'informations_blocage' => $this->when(
               $this->type === 'epargne' && ($this->statut === 'bloque' || $this->dateBlocage !== null),
               [
                   'motifBlocage' => $this->motifBlocage,
                   'dateBlocage' => $this->dateBlocage?->toISOString(),
                   'dateDeblocagePrevue' => $this->dateDeblocagePrevue?->toISOString(),
                   'motifDeblocage' => $this->motifDeblocage,
                   'dateDeblocage' => $this->dateDeblocage?->toISOString(),
               ]
           ),
           'metadata' => $this->metadonnees,
       ];
   }
}

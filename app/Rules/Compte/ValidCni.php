<?php

namespace App\Rules\Compte;


use Closure;
use Illuminate\Contracts\Validation\ValidationRule;


class ValidCni implements ValidationRule
{
   /**
    * Run the validation rule.
    *
    * Format valide :
    * - Commence par 1 ou 2
    * - 2ème caractère : chiffre (0-9) ou lettre majuscule (A-Z)
    * - Suivi de 11 chiffres (13 caractères au total)
    *
    * Exemples : "1 G01 1985 00654" ou "1 202 1985 00732"
    *
    * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
    */
   public function validate(string $attribute, mixed $value, Closure $fail): void
   {
       // Retirer les espaces pour faciliter la validation
       $cniSansEspaces = str_replace(' ', '', $value);


       // Vérifier le format : commence par 1 ou 2, puis chiffre ou lettre majuscule, puis 11 chiffres
       // Format attendu sans espaces : 1G0119850065 (13 caractères au total)
       if (!preg_match('/^[12][0-9A-Z][0-9]{11}$/', $cniSansEspaces)) {
           $fail('Le numéro de CNI est invalide');
       }
   }
}

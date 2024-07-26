<?php

namespace App\Services;

use App\Models\Beneficiary;

class BeneficiaryService
{
    public function addBeneficiary($request){
        $beneficiary = Beneficiary::query()->create([]);


        return ['volunteers' => $volunteer,'message' => $message ,'code' => $code];
    }

}

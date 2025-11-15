<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\DoctorBankDetailCollection;
//IMPORT_CLASS
class BankDetailDetailCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'bank_name' => $this->bank_name,
            'mobile_account' => $this->mobile_account,
            'account_holder_name' => $this->account_holder_name,
            'address' => $this->address,
            'branch' => $this->branch,
            'swift_code' => $this->swift_code,
            'name' => $this->name,
            'account_number' => $this->account_number,
            
            'doctorBankDetails'=> new DoctorBankDetailCollection($this->doctorBankDetails),
            //MORE_KEYS
            ];
    }


    public function with($request)
    {
            if ($this->resource === null) 
            {
                return [
                    'success' => false,
                    'result' => false,
                    'status' => 404
                ];
            }
            return [
                'success' => true,
                'result' => true,
                'status' => 200
            ];
    }
}
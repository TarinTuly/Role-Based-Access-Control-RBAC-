<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class BankDetailCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return $this->collection->map(function ($data) 
        {
            if ($this->collection->isEmpty()) 
            {
                return [];
            }
            
            return [
                
            'id' => $data->id,
            'bank_name' => $data->bank_name,
            'mobile_account' => $data->mobile_account,
            'account_holder_name' => $data->account_holder_name,
            'address' => $data->address,
            'branch' => $data->branch,
            'swift_code' => $data->swift_code,
            'name' => $data->name,
            'account_number' => $data->account_number,
            
            ];
        });
    }
    public function with($request)
    {
        if ($this->collection->isEmpty()) 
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
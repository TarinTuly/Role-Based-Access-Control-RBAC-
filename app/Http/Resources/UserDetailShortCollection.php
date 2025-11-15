<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserDetailShortCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'email' => $this->email,
            'full_name' => $this->full_name,
            'phone_number' => $this->phone_number,
            'otp' => $this->otp,
            'timezone_code' => $this->timezone_code,
            'timezone_utc' => $this->timezone_utc,
            'address' => $this->address,
            'area' => $this->area,
            'city' => $this->city,
            'country' => $this->country,
            'division' => $this->division,
            'dob' => $this->dob,
            'gender' => $this->gender,
            'usertype' => $this->usertype,
            'language' => $this->language,
            'is_profile_created' => $this->is_profile_created,
            'is_information_completed' => $this->is_information_completed,
            'is_active' => $this->is_active,
            'is_verified' => $this->is_verified,
            'language' => $this->language,
            
            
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
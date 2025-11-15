<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class UserCollection extends ResourceCollection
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
            'email' => $data->email,
            'full_name' => $data->full_name,
            'phone_number' => $data->phone_number,
            'otp' => $data->otp,
            'timezone_code' => $data->timezone_code,
            'timezone_utc' => $data->timezone_utc,
            'address' => $data->address,
            'area' => $data->area,
            'city' => $data->city,
            'country' => $data->country,
            'division' => $data->division,
            'dob' => $data->dob,
            'gender' => $data->gender,
            'usertype' => $data->usertype,
            'language' => $data->language,
            'is_profile_created' => $data->is_profile_created,
            'is_information_completed' => $data->is_information_completed,
            'is_active' => $data->is_active,
            'is_verified' => $data->is_verified,
            'language' => $data->language,
            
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
<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\AppointmentDetailShortCollection;
use App\Http\Resources\PrescriptionComplainCollection;
use App\Http\Resources\PrescriptionMedicineCollection;
use App\Http\Resources\PrescriptionDygnosiCollection;
use App\Http\Resources\AdviceCollection;
use App\Http\Resources\InvestigationCollection;
//IMPORT_CLASS
class PrescriptionDetailCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'advice' => $this->advice,
            'investigation' => $this->investigation,
            'need_follow_up_consultation' => $this->need_follow_up_consultation,
            'appointment' => new AppointmentDetailShortCollection($this->appointment),
            
            'prescriptionComplains'=> new PrescriptionComplainCollection($this->prescriptionComplains),
            'prescriptionMedicines'=> new PrescriptionMedicineCollection($this->prescriptionMedicines),
            'prescriptionDygnosis'=> new PrescriptionDygnosiCollection($this->prescriptionDygnosis),
            'advice'=> new AdviceCollection($this->advice),
            'investigations'=> new InvestigationCollection($this->investigations),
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
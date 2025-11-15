<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class PrescriptionMedicine extends Model
{
    use TorkActivityLogTrait;
    protected $table='prescription_medicines';
    protected $guarded = [];     
    
    
                            public function scopeWithPrescription($query)
                            {
                                return $query->leftJoin('prescriptions', 'prescription_medicines.prescription_id', '=', 'prescriptions.id');
                            }
                            
                        public function prescription()
                        {
                            return $this->belongsTo(Prescription::class,'prescription_id','id');
                        }
                        
                            public function scopeWithMedicine($query)
                            {
                                return $query->leftJoin('medicines', 'prescription_medicines.medicine_id', '=', 'medicines.id');
                            }
                            
                        public function medicine()
                        {
                            return $this->belongsTo(Medicine::class,'medicine_id','id');
                        }
                        //RELATIONAL METHOD
                        
                            
                        
                            
}

?>

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class PrescriptionDygnosi extends Model
{
    use TorkActivityLogTrait;
    protected $table='prescription_dygnosis';
    protected $guarded = [];     
    
    
                            public function scopeWithPrescription($query)
                            {
                                return $query->leftJoin('prescriptions', 'prescription_dygnosis.prescription_id', '=', 'prescriptions.id');
                            }
                            
                        public function prescription()
                        {
                            return $this->belongsTo(Prescription::class,'prescription_id','id');
                        }
                        
                            public function scopeWithDiagnosi($query)
                            {
                                return $query->leftJoin('diagnosis', 'prescription_dygnosis.diagnosis_id', '=', 'diagnosis.id');
                            }
                            
                        public function diagnosi()
                        {
                            return $this->belongsTo(Diagnosi::class,'diagnosis_id','id');
                        }
                        //RELATIONAL METHOD
                        
                            
                        
                            
}

?>

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class PrescriptionComplain extends Model
{
    use TorkActivityLogTrait;
    protected $table='prescription_complains';
    protected $guarded = [];     
    
    
                            public function scopeWithPrescription($query)
                            {
                                return $query->leftJoin('prescriptions', 'prescription_complains.prescription_id', '=', 'prescriptions.id');
                            }
                            
                        public function prescription()
                        {
                            return $this->belongsTo(Prescription::class,'prescription_id','id');
                        }
                        
                            public function scopeWithComplain($query)
                            {
                                return $query->leftJoin('complains', 'prescription_complains.complain_id', '=', 'complains.id');
                            }
                            
                        public function complain()
                        {
                            return $this->belongsTo(Complain::class,'complain_id','id');
                        }
                        //RELATIONAL METHOD
                        
                            
                        
                            
}

?>

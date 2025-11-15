<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class Investigation extends Model
{
    use TorkActivityLogTrait;
    protected $table='investigations';
    protected $guarded = [];     
    
    
                            public function scopeWithPrescription($query)
                            {
                                return $query->leftJoin('prescriptions', 'investigations.prescription_id', '=', 'prescriptions.id');
                            }
                            
                        public function prescription()
                        {
                            return $this->belongsTo(Prescription::class,'prescription_id','id');
                        }
                        //RELATIONAL METHOD
                        
                            
}

?>

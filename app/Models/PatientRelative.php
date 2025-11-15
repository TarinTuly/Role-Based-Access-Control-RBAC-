<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class PatientRelative extends Model
{
    use TorkActivityLogTrait;
    protected $table='patient_relatives';
    protected $guarded = [];     
    
    
                            public function scopeWithPatient($query)
                            {
                                return $query->leftJoin('patients', 'patient_relatives.patient_id', '=', 'patients.id');
                            }
                            
                        public function patient()
                        {
                            return $this->belongsTo(Patient::class,'patient_id','id');
                        }
                        //RELATIONAL METHOD
                        
                            
}

?>

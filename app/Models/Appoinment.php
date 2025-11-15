<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class Appoinment extends Model
{
    use TorkActivityLogTrait;
    protected $table='appoinments';
    protected $guarded = [];     
    
    
                            public function scopeWithDoctor($query)
                            {
                                return $query->leftJoin('doctors', 'appoinments.doctor_id', '=', 'doctors.id');
                            }
                            
                        public function doctor()
                        {
                            return $this->belongsTo(Doctor::class,'doctor_id','id');
                        }
                        
                            public function scopeWithPatient($query)
                            {
                                return $query->leftJoin('patients', 'appoinments.patient_id', '=', 'patients.id');
                            }
                            
                        public function patient()
                        {
                            return $this->belongsTo(Patient::class,'patient_id','id');
                        }
                        
                            public function scopeWithSlot($query)
                            {
                                return $query->leftJoin('slots', 'appoinments.slot_id', '=', 'slots.id');
                            }
                            
                        public function slot()
                        {
                            return $this->belongsTo(Slot::class,'slot_id','id');
                        }
                        //RELATIONAL METHOD
                        
                            
                        
                            
                        
                            
}

?>

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class Prescription extends Model
{
    use TorkActivityLogTrait;
    protected $table='prescriptions';
    protected $guarded = [];     
    
    
                            public function scopeWithAppointment($query)
                            {
                                return $query->leftJoin('appointments', 'prescriptions.appointment_id', '=', 'appointments.id');
                            }
                            
                        public function appointment()
                        {
                            return $this->belongsTo(Appointment::class,'appointment_id','id');
                        }
                        
                        public function prescriptionComplains()
                        {
                            return $this->hasMany(PrescriptionComplain::class,'prescription_id');
                        }
                        
                        public function prescriptionMedicines()
                        {
                            return $this->hasMany(PrescriptionMedicine::class,'prescription_id');
                        }
                        
                        public function prescriptionDygnosis()
                        {
                            return $this->hasMany(PrescriptionDygnosi::class,'prescription_id');
                        }
                        
                        public function advice()
                        {
                            return $this->hasMany(Advice::class,'prescription_id');
                        }
                        
                        public function investigations()
                        {
                            return $this->hasMany(Investigation::class,'prescription_id');
                        }
                        //RELATIONAL METHOD
                        
                        
                        
                        
                        
                        
                            
}

?>

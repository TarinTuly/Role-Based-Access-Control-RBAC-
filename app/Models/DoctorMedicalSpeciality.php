<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class DoctorMedicalSpeciality extends Model
{
    use TorkActivityLogTrait;
    protected $table='doctor_medical_specialities';
    protected $guarded = [];     
    
    
                            public function scopeWithDoctor($query)
                            {
                                return $query->leftJoin('doctors', 'doctor_medical_specialities.doctor_id', '=', 'doctors.id');
                            }
                            
                        public function doctor()
                        {
                            return $this->belongsTo(Doctor::class,'doctor_id','id');
                        }
                        
                            public function scopeWithMedicalSpeciality($query)
                            {
                                return $query->leftJoin('medical_specialities', 'doctor_medical_specialities.medical_speciality_id', '=', 'medical_specialities.id');
                            }
                            
                        public function medicalSpeciality()
                        {
                            return $this->belongsTo(MedicalSpeciality::class,'medical_speciality_id','id');
                        }
                        //RELATIONAL METHOD
                        
                            
                        
                            
}

?>

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class DoctorMedicalCertificate extends Model
{
    use TorkActivityLogTrait;
    protected $table='doctor_medical_certificates';
    protected $guarded = [];     
    
    
                            public function scopeWithDoctor($query)
                            {
                                return $query->leftJoin('doctors', 'doctor_medical_certificates.doctor_id', '=', 'doctors.id');
                            }
                            
                        public function doctor()
                        {
                            return $this->belongsTo(Doctor::class,'doctor_id','id');
                        }
                        
                            public function scopeWithMedicalCertificate($query)
                            {
                                return $query->leftJoin('medical_certificates', 'doctor_medical_certificates.medical_certificate_id', '=', 'medical_certificates.id');
                            }
                            
                        public function medicalCertificate()
                        {
                            return $this->belongsTo(MedicalCertificate::class,'medical_certificate_id','id');
                        }
                        //RELATIONAL METHOD
                        
                            
                        
                            
}

?>

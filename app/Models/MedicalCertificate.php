<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class MedicalCertificate extends Model
{
    use TorkActivityLogTrait;
    protected $table='medical_certificates';
    protected $guarded = [];     
    
    
                        public function doctorMedicalCertificates()
                        {
                            return $this->hasMany(DoctorMedicalCertificate::class,'medical_certificate_id');
                        }
                        //RELATIONAL METHOD
                        
}

?>

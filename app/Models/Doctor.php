<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class Doctor extends Model
{
    use TorkActivityLogTrait;
    protected $table='doctors';
    protected $guarded = [];     
    
    
                            public function scopeWithUser($query)
                            {
                                return $query->leftJoin('users', 'doctors.user_id', '=', 'users.id');
                            }
                            
                        public function user()
                        {
                            return $this->belongsTo(User::class,'user_id','id');
                        }
                        
                        public function slots()
                        {
                            return $this->hasMany(Slot::class,'doctor_id');
                        }
                        
                        public function appoinments()
                        {
                            return $this->hasMany(Appoinment::class,'doctor_id');
                        }
                        
                        public function doctorProfileDetails()
                        {
                            return $this->hasMany(DoctorProfileDetail::class,'doctor_id');
                        }
                        
                        public function doctorBankDetails()
                        {
                            return $this->hasMany(DoctorBankDetail::class,'doctor_id');
                        }
                        
                        public function doctorMedicalCategories()
                        {
                            return $this->hasMany(DoctorMedicalCategory::class,'doctor_id');
                        }
                        
                        public function doctorMedicalCertificates()
                        {
                            return $this->hasMany(DoctorMedicalCertificate::class,'doctor_id');
                        }
                        
                        public function doctorMedicalSpecialities()
                        {
                            return $this->hasMany(DoctorMedicalSpeciality::class,'doctor_id');
                        }
                        
                        public function doctorGovtDetails()
                        {
                            return $this->hasMany(DoctorGovtDetail::class,'doctor_id');
                        }
                        //RELATIONAL METHOD
                        
                        
                        
                        
                        
                        
                        
                        
                        
                            
}

?>

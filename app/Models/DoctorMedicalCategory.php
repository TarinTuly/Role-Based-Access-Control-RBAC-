<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class DoctorMedicalCategory extends Model
{
    use TorkActivityLogTrait;
    protected $table='doctor_medical_category';
    protected $guarded = [];     
    
    
                            public function scopeWithDoctor($query)
                            {
                                return $query->leftJoin('doctors', 'doctor_medical_category.doctor_id', '=', 'doctors.id');
                            }
                            
                        public function doctor()
                        {
                            return $this->belongsTo(Doctor::class,'doctor_id','id');
                        }
                        
                            public function scopeWithMedicalCategory($query)
                            {
                                return $query->leftJoin('medical_categories', 'doctor_medical_category.medical_category_id', '=', 'medical_categories.id');
                            }
                            
                        public function medicalCategory()
                        {
                            return $this->belongsTo(MedicalCategory::class,'medical_category_id','id');
                        }
                        //RELATIONAL METHOD
                        
                            
                        
                            
}

?>

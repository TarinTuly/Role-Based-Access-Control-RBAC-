<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class MedicalSpeciality extends Model
{
    use TorkActivityLogTrait;
    protected $table='medical_specialities';
    protected $guarded = [];     
    
    
                        public function doctorMedicalSpecialities()
                        {
                            return $this->hasMany(DoctorMedicalSpeciality::class,'medical_speciality_id');
                        }
                        //RELATIONAL METHOD
                        
}

?>

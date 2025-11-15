<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class DoctorProfileDetail extends Model
{
    use TorkActivityLogTrait;
    protected $table='doctor_profile_details';
    protected $guarded = [];     
    
    
                            public function scopeWithDoctor($query)
                            {
                                return $query->leftJoin('doctor', 'doctor_profile_details.doctor_id', '=', 'doctor.id');
                            }
                            
                        public function doctor()
                        {
                            return $this->belongsTo(Doctor::class,'doctor_id','id');
                        }
                        //RELATIONAL METHOD
                        
                            
}

?>

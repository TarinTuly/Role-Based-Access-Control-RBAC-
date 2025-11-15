<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class DoctorGovtDetail extends Model
{
    use TorkActivityLogTrait;
    protected $table='doctor_govt_details';
    protected $guarded = [];     
    
    
                            public function scopeWithDoctor($query)
                            {
                                return $query->leftJoin('doctors', 'doctor_govt_details.doctor_id', '=', 'doctors.id');
                            }
                            
                        public function doctor()
                        {
                            return $this->belongsTo(Doctor::class,'doctor_id','id');
                        }
                        
                            public function scopeWithGovtDetail($query)
                            {
                                return $query->leftJoin('govt_details', 'doctor_govt_details.govt_details_id', '=', 'govt_details.id');
                            }
                            
                        public function govtDetail()
                        {
                            return $this->belongsTo(GovtDetail::class,'govt_details_id','id');
                        }
                        //RELATIONAL METHOD
                        
                            
                        
                            
}

?>

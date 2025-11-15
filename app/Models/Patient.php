<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class Patient extends Model
{
    use TorkActivityLogTrait;
    protected $table='patients';
    protected $guarded = [];     
    
    
                            public function scopeWithUser($query)
                            {
                                return $query->leftJoin('users', 'patients.user_id', '=', 'users.id');
                            }
                            
                        public function user()
                        {
                            return $this->belongsTo(User::class,'user_id','id');
                        }
                        
                            public function scopeWithDisease($query)
                            {
                                return $query->leftJoin('diseases', 'patients.disease_id', '=', 'diseases.id');
                            }
                            
                        public function disease()
                        {
                            return $this->belongsTo(Disease::class,'disease_id','id');
                        }
                        
                        public function appoinments()
                        {
                            return $this->hasMany(Appoinment::class,'patient_id');
                        }
                        
                        public function patientRelatives()
                        {
                            return $this->hasMany(PatientRelative::class,'patient_id');
                        }
                        //RELATIONAL METHOD
                        
                        
                        
                            
                        
                            
}

?>

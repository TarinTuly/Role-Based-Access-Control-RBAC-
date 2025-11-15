<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class Slot extends Model
{
    use TorkActivityLogTrait;
    protected $table='slots';
    protected $guarded = [];     
    
    
                            public function scopeWithDoctor($query)
                            {
                                return $query->leftJoin('doctors', 'slots.doctor_id', '=', 'doctors.id');
                            }
                            
                        public function doctor()
                        {
                            return $this->belongsTo(Doctor::class,'doctor_id','id');
                        }
                        
                        public function appoinments()
                        {
                            return $this->hasMany(Appoinment::class,'slot_id');
                        }
                        //RELATIONAL METHOD
                        
                        
                            
}

?>

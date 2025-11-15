<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class Appointment extends Model
{
    use TorkActivityLogTrait;
    protected $table='appointments';
    protected $guarded = [];     
    
    
                        public function prescriptions()
                        {
                            return $this->hasMany(Prescription::class,'appointment_id');
                        }
                        //RELATIONAL METHOD
                        
}

?>

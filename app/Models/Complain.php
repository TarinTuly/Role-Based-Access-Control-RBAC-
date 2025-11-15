<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class Complain extends Model
{
    use TorkActivityLogTrait;
    protected $table='complains';
    protected $guarded = [];     
    
    
                        public function prescriptionComplains()
                        {
                            return $this->hasMany(PrescriptionComplain::class,'complain_id');
                        }
                        //RELATIONAL METHOD
                        
}

?>

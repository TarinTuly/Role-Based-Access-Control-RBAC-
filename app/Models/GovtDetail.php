<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class GovtDetail extends Model
{
    use TorkActivityLogTrait;
    protected $table='govt_details';
    protected $guarded = [];     
    
    
                        public function doctorGovtDetails()
                        {
                            return $this->hasMany(DoctorGovtDetail::class,'govt_details_id');
                        }
                        //RELATIONAL METHOD
                        
}

?>

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class Medicine extends Model
{
    use TorkActivityLogTrait;
    protected $table='medicines';
    protected $guarded = [];     
    
    
                        public function prescriptionMedicines()
                        {
                            return $this->hasMany(PrescriptionMedicine::class,'medicine_id');
                        }
                        //RELATIONAL METHOD
                        
}

?>

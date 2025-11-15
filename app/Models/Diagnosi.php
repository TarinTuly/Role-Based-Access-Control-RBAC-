<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class Diagnosi extends Model
{
    use TorkActivityLogTrait;
    protected $table='diagnosis';
    protected $guarded = [];     
    
    
                        public function prescriptionDygnosis()
                        {
                            return $this->hasMany(PrescriptionDygnosi::class,'diagnosis_id');
                        }
                        //RELATIONAL METHOD
                        
}

?>

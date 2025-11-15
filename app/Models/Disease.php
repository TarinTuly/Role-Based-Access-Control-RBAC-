<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class Disease extends Model
{
    use TorkActivityLogTrait;
    protected $table='diseases';
    protected $guarded = [];     
    
    
                        public function patients()
                        {
                            return $this->hasMany(Patient::class,'disease_id');
                        }
                        //RELATIONAL METHOD
                        
}

?>

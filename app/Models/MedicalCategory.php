<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class MedicalCategory extends Model
{
    use TorkActivityLogTrait;
    protected $table='medical_categories';
    protected $guarded = [];     
    
    
                        public function doctorMedicalCategories()
                        {
                            return $this->hasMany(DoctorMedicalCategory::class,'medical_category_id');
                        }
                        //RELATIONAL METHOD
                        
}

?>

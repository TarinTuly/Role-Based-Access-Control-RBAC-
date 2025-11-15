<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class BankDetail extends Model
{
    use TorkActivityLogTrait;
    protected $table='bank_details';
    protected $guarded = [];     
    
    
                        public function doctorBankDetails()
                        {
                            return $this->hasMany(DoctorBankDetail::class,'bank_details_id');
                        }
                        //RELATIONAL METHOD
                        
}

?>

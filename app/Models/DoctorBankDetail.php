<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class DoctorBankDetail extends Model
{
    use TorkActivityLogTrait;
    protected $table='doctor_bank_details';
    protected $guarded = [];     
    
    
                            public function scopeWithDoctor($query)
                            {
                                return $query->leftJoin('doctors', 'doctor_bank_details.doctor_id', '=', 'doctors.id');
                            }
                            
                        public function doctor()
                        {
                            return $this->belongsTo(Doctor::class,'doctor_id','id');
                        }
                        
                            public function scopeWithBankDetail($query)
                            {
                                return $query->leftJoin('bank_details', 'doctor_bank_details.bank_details_id', '=', 'bank_details.id');
                            }
                            
                        public function bankDetail()
                        {
                            return $this->belongsTo(BankDetail::class,'bank_details_id','id');
                        }
                        //RELATIONAL METHOD
                        
                            
                        
                            
}

?>

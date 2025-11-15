<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class Notification extends Model
{
    use TorkActivityLogTrait;
    protected $table='notifications';
    protected $guarded = [];     
    
    
                            public function scopeWithUser($query)
                            {
                                return $query->leftJoin('users', 'notifications.user_id', '=', 'users.id');
                            }
                            
                        public function user()
                        {
                            return $this->belongsTo(User::class,'user_id','id');
                        }
                        //RELATIONAL METHOD
                        
                            
}

?>

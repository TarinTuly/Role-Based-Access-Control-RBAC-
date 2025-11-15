<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//Activity Log
use App\Traits\TorkActivityLogTrait;

class Featureflag extends Model
{
    use TorkActivityLogTrait;
    protected $table='featureflags';
    protected $guarded = [];     
    
    //RELATIONAL METHOD
}

?>

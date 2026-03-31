<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NextPm extends Model
{
    protected $table = 'next_pms'; 
    
    protected $fillable = ['EQUIP_NO', 'NEXT_PM_DATE'];
}
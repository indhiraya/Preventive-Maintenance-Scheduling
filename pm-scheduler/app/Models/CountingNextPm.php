<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountingNextPm extends Model
{
    protected $table = 'counting_next_pm';

    protected $fillable = [
        'EQUIP_NO',
        'selisih_hari',
        'eta',
        'beta',
        'sum_next_day'
    ];

    protected $casts = [
        'selisih_hari' => 'array',
    ];
}
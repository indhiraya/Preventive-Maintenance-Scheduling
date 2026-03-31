<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoryMaintenance extends Model
{
    protected $table = 'history_maintenances';

    protected $fillable = [
        'DSTRCT_CODE', 'WORK_ORDER', 'WO_DESC', 'STD_JOB_NO', 
        'SJ_DSTRCT_CODE', 'WO_TYPE', 'MAINT_TYPE', 'ORIG_PRIORITY', 
        'ORIGINATOR_ID', 'WO_STATUS_M', 'WO_STATUS_U', 'RAISED_DATE', 
        'BULAN', 'BULAN_TEXT', 'REQ_BY_DATE', 'PLAN_FIN_DATE', 
        'COMPLETED_BY', 'CLOSED_DT', 'PARENT_WO', 'WORK_GROUP', 
        'ASSIGN_PERSON', 'PLAN_PRIORITY', 'EQUIP_NO', 'TAHUN', 
        'BULAN2', 'ACCOUNT_CODE', 'FUNGSI'
    ];

    public $timestamps = false;

    protected $casts = [
        'RAISED_DATE'   => 'date',
        'REQ_BY_DATE'   => 'date',
        'PLAN_FIN_DATE' => 'date',
        'CLOSED_DT'     => 'date',
        'TAHUN'         => 'integer',
        'BULAN'         => 'integer',
        'BULAN2'        => 'integer',
    ];

    protected $attributes = [
        'DSTRCT_CODE' => null,
        'WORK_ORDER'  => null,
    ];
}
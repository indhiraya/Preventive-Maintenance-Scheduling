<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('history_maintenances', function (Blueprint $table) {
            $table->id();
            $table->string('DSTRCT_CODE')->nullable();
            $table->string('WORK_ORDER')->nullable();
            $table->string('WO_DESC')->nullable();
            $table->string('STD_JOB_NO')->nullable();
            $table->string('SJ_DSTRCT_CODE')->nullable();
            $table->string('WO_TYPE')->nullable();
            $table->string('MAINT_TYPE')->nullable();
            $table->string('ORIG_PRIORITY')->nullable();
            $table->string('ORIGINATOR_ID')->nullable();
            $table->string('WO_STATUS_M')->nullable();
            $table->string('WO_STATUS_U')->nullable();
            $table->date('RAISED_DATE')->nullable();
            $table->integer('BULAN')->nullable();
            $table->string('BULAN_TEXT')->nullable();
            $table->date('REQ_BY_DATE')->nullable();
            $table->date('PLAN_FIN_DATE')->nullable();
            $table->string('COMPLETED_BY')->nullable();
            $table->date('CLOSED_DT')->nullable();
            $table->string('PARENT_WO')->nullable();
            $table->string('WORK_GROUP')->nullable();
            $table->string('ASSIGN_PERSON')->nullable();
            $table->string('PLAN_PRIORITY')->nullable();
            $table->string('EQUIP_NO')->nullable();
            $table->integer('TAHUN')->nullable();
            $table->string('BULAN2')->nullable();
            $table->string('ACCOUNT_CODE')->nullable();
            $table->string('FUNGSI')->nullable();
            $table->timestamps();
        });
    }
};
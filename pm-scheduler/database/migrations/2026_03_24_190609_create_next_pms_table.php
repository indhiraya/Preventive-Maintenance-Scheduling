<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('next_pms', function (Blueprint $table) {
            $table->id();
            $table->string('EQUIP_NO'); // Tidak unik, bisa muncul berkali-kali untuk histori jadwal
            $table->date('NEXT_PM_DATE');
            $table->timestamps();
        });
    }
};

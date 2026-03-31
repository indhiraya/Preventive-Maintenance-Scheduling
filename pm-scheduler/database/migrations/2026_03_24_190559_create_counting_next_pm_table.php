<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('counting_next_pm', function (Blueprint $table) {
            $table->id();
            $table->string('EQUIP_NO')->unique(); // Index otomatis karena unique
            $table->json('selisih_hari')->nullable(); // Menggunakan tipe json asli
            $table->float('eta')->nullable();
            $table->float('beta')->nullable();
            $table->integer('sum_next_day')->nullable();
            $table->timestamps();
        });
    }
};

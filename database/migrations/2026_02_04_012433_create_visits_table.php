<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->string('visitor_nik');
            $table->string('instansi');
            $table->string('tujuan');
            $table->timestamp('check_in');
            $table->timestamp('check_out')->nullable();
            $table->foreignId('user_id')->constrained(); // Security yang bertugas
            $table->timestamps();
        
            $table->foreign('visitor_nik')->references('nik')->on('visitors');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};

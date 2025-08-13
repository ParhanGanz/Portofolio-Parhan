<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('kemampuans', function (Blueprint $table) {
        $table->id();
        $table->string('nama');         // Nama skill
        $table->string('tingkat');      // Misalnya Beginner, Intermediate, Expert
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kemampuans');
    }
};

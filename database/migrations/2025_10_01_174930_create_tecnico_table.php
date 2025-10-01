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
    Schema::create('tecnico', function (Blueprint $table) {
        $table->id();
        $table->string('nombre', 100);
        $table->string('especialidad', 100)->nullable();
        $table->string('telefono', 15)->nullable();
        $table->string('email', 100)->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('tecnico');
}

};

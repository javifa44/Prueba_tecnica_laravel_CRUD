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
    Schema::create('equipo', function (Blueprint $table) {
        $table->id();
        $table->foreignId('cliente_id')->constrained('cliente')->onDelete('cascade');
        $table->foreignId('marca_id')->constrained('marca')->onDelete('cascade');
        $table->string('tipo', 50);
        $table->string('modelo', 100);
        $table->date('fecha_ingreso')->useCurrent();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('equipo');
}

};

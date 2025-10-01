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
    Schema::create('servicio', function (Blueprint $table) {
        $table->id();
        $table->foreignId('equipo_id')->constrained('equipo')->onDelete('cascade');
        $table->foreignId('tecnico_id')->nullable()->constrained('tecnico')->nullOnDelete();
        $table->date('fecha_recepcion')->useCurrent();
        $table->enum('estado', ['recibiendo', 'reparando', 'finalizado', 'entregado']);
        $table->text('diagnostico')->nullable();
        $table->text('solucion')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('servicio');
}

};

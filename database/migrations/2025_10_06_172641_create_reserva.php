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
    Schema::create('reserva', function (Blueprint $table) {
        $table->id();
        $table->text('nome');
        $table->text('evento');
        $table->text('local');
        $table->decimal('valor', 8, 2);
        $table->dateTime('horario');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reserva'); // Corrigido: alterado 'autores' para 'reserva'
    }
};
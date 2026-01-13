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
        // La tabla requisitos probablemente ya existe en la base de datos existente
        // Esta migración solo crea la tabla si no existe
        if (!Schema::hasTable('requisitos')) {
            Schema::create('requisitos', function (Blueprint $table) {
                $table->increments('id_requisito');
                $table->string('nombre', 255);
                $table->text('descripcion')->nullable();
                $table->boolean('obligatorio')->default(true);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requisitos');
    }
};

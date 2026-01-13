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
        // La tabla tramites ya existe en la base de datos maate
        // No crear si ya existe
        if (!Schema::hasTable('tramites')) {
            Schema::create('tramites', function (Blueprint $table) {
                $table->id();
                $table->string('tipo', 50)->nullable();
                $table->string('categoria', 50)->nullable();
                $table->string('responsable', 150)->nullable();
                $table->date('fecha')->nullable();
                $table->string('estado', 50)->nullable();
                $table->text('observaciones')->nullable();
                $table->string('id_original', 50)->nullable();
                $table->text('requisitos')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tramites');
    }
};


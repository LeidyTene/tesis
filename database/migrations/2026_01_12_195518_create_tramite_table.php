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
        Schema::create('tramite', function (Blueprint $table) {
            $table->id('id_tramite');
            $table->string('codigo', 50)->unique();
            $table->string('responsable', 150)->nullable();
            $table->unsignedBigInteger('id_usuario')->nullable();
            $table->unsignedBigInteger('id_tipo')->nullable();
            $table->unsignedBigInteger('id_estado')->nullable();
            $table->string('tipo', 50)->nullable();
            $table->string('categoria', 50)->nullable();
            $table->date('fecha')->nullable();
            $table->string('estado', 50)->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('fecha_actualizacion')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tramite');
    }
};

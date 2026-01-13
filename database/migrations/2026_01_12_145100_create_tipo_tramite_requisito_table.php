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
        // Crear tabla de asociación entre requisitos y tipos de trámite
        if (!Schema::hasTable('tipo_tramite_requisito') && !Schema::hasTable('requisito_tipo_tramite')) {
            Schema::create('tipo_tramite_requisito', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('id_tipo');
                $table->unsignedInteger('id_requisito');
                $table->timestamps();
                
                $table->unique(['id_tipo', 'id_requisito']);
                $table->index('id_tipo');
                $table->index('id_requisito');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipo_tramite_requisito');
    }
};

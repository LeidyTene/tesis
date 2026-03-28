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
        if (!Schema::hasTable('rua')) {
            Schema::create('rua', function (Blueprint $table) {
                $table->string('ruaa_id')->primary();
                $table->string('codigo_unico')->nullable();
                $table->string('fecha_de_inicio')->nullable();
                $table->string('nombre_usuario_autorizado')->nullable();
                $table->string('cota_de_fuente')->nullable();
                $table->string('nombre_fuente')->nullable();
                $table->string('estado_tramite')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rua');
    }
};

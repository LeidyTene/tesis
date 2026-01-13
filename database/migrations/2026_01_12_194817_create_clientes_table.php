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
        if (!Schema::hasTable('clientes')) {
            Schema::create('clientes', function (Blueprint $table) {
                $table->id('id_cliente');
                $table->string('nombres')->required();
                $table->string('documento')->nullable();
                $table->string('telefono')->required();
                $table->string('email')->nullable();
                $table->text('direccion')->nullable();
                $table->timestamp('fecha_creacion')->useCurrent();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};

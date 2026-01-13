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
        if (!Schema::hasTable('tramite_requisitos')) {
            Schema::create('tramite_requisitos', function (Blueprint $table) {
                $table->id('id_tramite_requisito');
                $table->unsignedBigInteger('id_tramite');
                $table->unsignedInteger('id_requisito');
                $table->boolean('cumplido')->default(false);
                $table->text('archivo')->nullable();
                $table->timestamp('fecha_cumplimiento')->nullable();
                $table->timestamps();
                
                $table->unique(['id_tramite', 'id_requisito']);
                $table->index('id_tramite');
                $table->index('id_requisito');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tramite_requisitos');
    }
};

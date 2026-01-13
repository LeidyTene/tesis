<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('clientes')) {
            if (!Schema::hasColumn('clientes', 'nombre_completo')) {
                Schema::table('clientes', function (Blueprint $table) {
                    $table->string('nombre_completo')->nullable()->after('nombres');
                });

                // Copiar valores desde 'nombres' a 'nombre_completo'
                DB::table('clientes')->update(['nombre_completo' => DB::raw('nombres')]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('clientes') && Schema::hasColumn('clientes', 'nombre_completo')) {
            Schema::table('clientes', function (Blueprint $table) {
                $table->dropColumn('nombre_completo');
            });
        }
    }
};

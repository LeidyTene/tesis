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
        if (Schema::hasTable('tramite') && !Schema::hasColumn('tramite', 'categoria')) {
            Schema::table('tramite', function (Blueprint $table) {
                $table->string('categoria', 50)->nullable()->after('observaciones');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('tramite') && Schema::hasColumn('tramite', 'categoria')) {
            Schema::table('tramite', function (Blueprint $table) {
                $table->dropColumn('categoria');
            });
        }
    }
};

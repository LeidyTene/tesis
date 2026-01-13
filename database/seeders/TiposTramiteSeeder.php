<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiposTramiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipos = [
            ['id_tipo' => 1, 'nombre' => 'Autorización Nueva'],
            ['id_tipo' => 2, 'nombre' => 'Renovación'],
            ['id_tipo' => 3, 'nombre' => 'Transferencia'],
        ];

        foreach ($tipos as $tipo) {
            $exists = DB::table('tipos_tramite')->where('id_tipo', $tipo['id_tipo'])->exists();
            if (!$exists) {
                DB::table('tipos_tramite')->insert($tipo);
            } else {
                DB::table('tipos_tramite')
                    ->where('id_tipo', $tipo['id_tipo'])
                    ->update(['nombre' => $tipo['nombre']]);
            }
        }
    }
}



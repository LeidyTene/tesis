<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstadosTramiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $estados = [
            ['id_estado' => 1, 'nombre' => 'Pendiente'],
            ['id_estado' => 2, 'nombre' => 'En proceso'],
            ['id_estado' => 3, 'nombre' => 'En revisión'],
            ['id_estado' => 4, 'nombre' => 'Finalizado'],
        ];

        foreach ($estados as $estado) {
            $exists = DB::table('estados_tramite')->where('id_estado', $estado['id_estado'])->exists();
            if (!$exists) {
                DB::table('estados_tramite')->insert($estado);
            } else {
                DB::table('estados_tramite')
                    ->where('id_estado', $estado['id_estado'])
                    ->update(['nombre' => $estado['nombre']]);
            }
        }
    }
}



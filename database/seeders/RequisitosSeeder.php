<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RequisitosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Requisitos Generales (aplican a todos)
        $requisitosGenerales = [
            'Solicitudes originales a computadora con nombres completos',
            'Caudal que necesita en L/s',
            'Certificado de gravamen (Art. 108)',
            'Nombre del cuerpo hídrico',
            'Correo electrónico para notificaciones',
        ];

        // Requisitos Consumo Humano
        $requisitosConsumoHumano = [
            'Censo poblacional',
            'Nombres y apellidos completos de cada consumidor',
            'Cédula física de ciudadanía de cada consumidor',
            'Número de cédula',
            'Integrantes por familia',
            'Ubicación de vivienda',
            'Firma de cada consumidor',
        ];

        // Requisitos Riego
        $requisitosRiego = [
            'Nombres y apellidos completos',
            'Cédula física de ciudadanía',
            'Número de cédula',
            'Área de riego',
            'Firma de cada consumidor',
        ];

        // Requisitos Abrevadero
        $requisitosAbrevadero = [
            'Nombres y apellidos completos',
            'Número de animales',
            'Cédula física de ciudadanía',
            'Número de cédula',
            'Firma de cada consumidor',
        ];

        // Requisitos Obras
        $requisitosObras = [
            'Solicitud',
            'Planos firmados',
            'Memoria técnica',
            'Resolución de uso de agua',
        ];

        // Requisitos Renovación
        $requisitosRenovacion = [
            'Tres solicitudes originales a computadora con: Nombre del titular, cuerpo hídrico, indicar si sigue usando el agua en mismas condiciones, y correo electrónico',
            'Para juntas: nombramiento y copia de personería jurídica',
            'Para juntas de riego: padrón de consumidores y horario de riego con firmas',
            'Copia de resolución de autorización de uso del agua a renovar',
            'Comprobante de pago de tarifa de uso de agua (factura o depósito)',
            'Cumplimiento de requisitos del Art. 108 de Recursos Hídricos',
        ];

        // Requisitos Transferencia
        $requisitosTransferencia = [
            'Tres solicitudes originales indicando motivos de transferencia',
            'Nombre del anterior titular, número de proceso y fecha de resolución',
            'Domicilio del anterior usuario y lugar de notificación',
            'Transferencia de dominio del bien inmueble realizada en forma total',
            'Indicar si se usará el recurso en mismas condiciones y objeto',
            'Pago por tarifa de agua actualizada (factura o comprobante)',
            'Copia de autorización de uso del agua',
        ];

        // Combinar todos los requisitos únicos
        $todosRequisitos = array_unique(array_merge(
            $requisitosGenerales,
            $requisitosConsumoHumano,
            $requisitosRiego,
            $requisitosAbrevadero,
            $requisitosObras,
            $requisitosRenovacion,
            $requisitosTransferencia
        ));

        // Insertar requisitos
        $requisitosIds = [];
        foreach ($todosRequisitos as $requisito) {
            $exists = DB::table('requisitos')->where('nombre', $requisito)->exists();
            if (!$exists) {
                $id = DB::table('requisitos')->insertGetId([
                    'nombre' => $requisito,
                    'descripcion' => null,
                    'obligatorio' => 1,
                ]);
                $requisitosIds[$requisito] = $id;
            } else {
                $req = DB::table('requisitos')->where('nombre', $requisito)->first();
                $requisitosIds[$requisito] = $req->id_requisito;
            }
        }

        // Asociar requisitos con tipos de trámite
        // Tipo 1: Autorización Nueva
        $tipoNueva = 1;
        $requisitosNueva = array_merge(
            $requisitosGenerales,
            $requisitosConsumoHumano,
            $requisitosRiego,
            $requisitosAbrevadero,
            $requisitosObras
        );

        foreach ($requisitosNueva as $reqNombre) {
            if (isset($requisitosIds[$reqNombre])) {
                $exists = DB::table('tipo_tramite_requisito')
                    ->where('id_tipo', $tipoNueva)
                    ->where('id_requisito', $requisitosIds[$reqNombre])
                    ->exists();
                
                if (!$exists) {
                    DB::table('tipo_tramite_requisito')->insert([
                        'id_tipo' => $tipoNueva,
                        'id_requisito' => $requisitosIds[$reqNombre],
                    ]);
                }
            }
        }

        // Tipo 2: Renovación
        $tipoRenovacion = 2;
        foreach ($requisitosRenovacion as $reqNombre) {
            if (isset($requisitosIds[$reqNombre])) {
                $exists = DB::table('tipo_tramite_requisito')
                    ->where('id_tipo', $tipoRenovacion)
                    ->where('id_requisito', $requisitosIds[$reqNombre])
                    ->exists();
                
                if (!$exists) {
                    DB::table('tipo_tramite_requisito')->insert([
                        'id_tipo' => $tipoRenovacion,
                        'id_requisito' => $requisitosIds[$reqNombre],
                    ]);
                }
            }
        }

        // Tipo 3: Transferencia
        $tipoTransferencia = 3;
        foreach ($requisitosTransferencia as $reqNombre) {
            if (isset($requisitosIds[$reqNombre])) {
                $exists = DB::table('tipo_tramite_requisito')
                    ->where('id_tipo', $tipoTransferencia)
                    ->where('id_requisito', $requisitosIds[$reqNombre])
                    ->exists();
                
                if (!$exists) {
                    DB::table('tipo_tramite_requisito')->insert([
                        'id_tipo' => $tipoTransferencia,
                        'id_requisito' => $requisitosIds[$reqNombre],
                    ]);
                }
            }
        }
    }
}



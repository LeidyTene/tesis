<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportesController extends Controller
{
    public function descargar($formato)
    {
        // Obtener los trámites
        $tramites = DB::table('tramite')
            ->join('tipos_tramite', 'tramite.id_tipo_tramite', '=', 'tipos_tramite.id_tipo')
            ->join('estados_tramite', 'tramite.id_estado', '=', 'estados_tramite.id_estado')
            ->leftJoin('clientes', 'tramite.id_cliente', '=', 'clientes.id_cliente')
            ->leftJoin('usuario', 'tramite.id_usuario_registro', '=', 'usuario.id_usuario')
            ->select(
                'tramite.codigo',
                'tramite.id_tramite',
                'tramite.fecha_solicitud',
                'tramite.categoria',
                'tipos_tramite.nombre as tipo_nombre',
                'estados_tramite.nombre as estado_nombre',
                'clientes.nombre_completo as cliente_nombre',
                'usuario.usuario as usuario_nombre'
            )
            ->orderBy('tramite.id_tramite', 'desc')
            ->limit(200)
            ->get();

        if ($formato === 'excel') {
            return $this->descargarExcel($tramites);
        } elseif ($formato === 'pdf') {
            return $this->descargarPDF($tramites);
        }

        return redirect()->back()->with('error', 'Formato no válido');
    }

    private function descargarExcel($tramites)
    {
        $filename = 'reportes_tramites_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=$filename",
        ];

        $callback = function() use ($tramites) {
            $file = fopen('php://output', 'w');
            
            // Escribir BOM para UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // Encabezados
            fputcsv($file, ['ID TRÁMITE', 'TIPO', 'CATEGORÍA', 'SOLICITANTE', 'FECHA', 'ESTADO'], ';');

            // Datos
            foreach ($tramites as $tramite) {
                $year = $tramite->fecha_solicitud ? date('Y', strtotime($tramite->fecha_solicitud)) : date('Y');
                $tramite_id = $tramite->codigo ?? ($tramite->id_tramite . "/" . $year . "/AL/AU");
                $fecha_formateada = $tramite->fecha_solicitud ? date('d/m/Y', strtotime($tramite->fecha_solicitud)) : '-';
                $tipo_display = $tramite->tipo_nombre ?? 'Trámite';
                $estado_text = $tramite->estado_nombre ?? 'En proceso';
                $categoria = !empty($tramite->categoria) ? ucfirst($tramite->categoria) : '-';
                $cliente = $tramite->cliente_nombre ?? $tramite->usuario_nombre ?? '-';

                fputcsv($file, [
                    $tramite_id,
                    $tipo_display,
                    $categoria,
                    $cliente,
                    $fecha_formateada,
                    $estado_text
                ], ';');
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    private function descargarPDF($tramites)
    {
        // Verificar si TCPDF está disponible
        if (!class_exists('TCPDF')) {
            // Si no está disponible, convertir a HTML y usar la librería que esté disponible
            // O retornar un error
            return redirect()->back()->with('error', 'La librería PDF no está disponible. Use Excel en su lugar.');
        }

        $pdf = new \TCPDF();
        $pdf->SetFont('helvetica', '', 10);
        $pdf->AddPage('L'); // Landscape

        // Título
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 10, 'Reporte de Trámites - MAATE', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(0, 5, 'Generado: ' . date('d/m/Y H:i:s'), 0, 1, 'C');
        $pdf->Ln(5);

        // Tabla
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetFillColor(10, 58, 102);
        $pdf->SetTextColor(255, 255, 255);
        
        $pdf->Cell(30, 7, 'ID Trámite', 1, 0, 'C', true);
        $pdf->Cell(35, 7, 'Tipo', 1, 0, 'C', true);
        $pdf->Cell(30, 7, 'Categoría', 1, 0, 'C', true);
        $pdf->Cell(50, 7, 'Solicitante', 1, 0, 'C', true);
        $pdf->Cell(25, 7, 'Fecha', 1, 0, 'C', true);
        $pdf->Cell(35, 7, 'Estado', 1, 1, 'C', true);

        // Datos
        $pdf->SetFont('helvetica', '', 8);
        $pdf->SetTextColor(0, 0, 0);
        
        foreach ($tramites as $tramite) {
            $year = $tramite->fecha_solicitud ? date('Y', strtotime($tramite->fecha_solicitud)) : date('Y');
            $tramite_id = $tramite->codigo ?? ($tramite->id_tramite . "/" . $year . "/AL/AU");
            $fecha_formateada = $tramite->fecha_solicitud ? date('d/m/Y', strtotime($tramite->fecha_solicitud)) : '-';
            $tipo_display = $tramite->tipo_nombre ?? 'Trámite';
            $estado_text = $tramite->estado_nombre ?? 'En proceso';
            $categoria = !empty($tramite->categoria) ? ucfirst($tramite->categoria) : '-';
            $cliente = $tramite->cliente_nombre ?? $tramite->usuario_nombre ?? '-';

            $pdf->Cell(30, 6, substr($tramite_id, 0, 15), 1, 0, 'L');
            $pdf->Cell(35, 6, substr($tipo_display, 0, 12), 1, 0, 'L');
            $pdf->Cell(30, 6, substr($categoria, 0, 12), 1, 0, 'L');
            $pdf->Cell(50, 6, substr($cliente, 0, 20), 1, 0, 'L');
            $pdf->Cell(25, 6, $fecha_formateada, 1, 0, 'C');
            $pdf->Cell(35, 6, substr($estado_text, 0, 15), 1, 1, 'L');
        }

        $filename = 'reportes_tramites_' . date('Y-m-d_H-i-s') . '.pdf';
        
        return response()->streamDownload(
            function() use ($pdf) {
                echo $pdf->Output('', 'S');
            },
            $filename,
            ['Content-Type' => 'application/pdf']
        );
    }
}

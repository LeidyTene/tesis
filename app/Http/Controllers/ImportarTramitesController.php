<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportarTramitesController extends Controller
{
    /**
     * Muestra la vista de importación de trámites.
     */
    public function showImportForm()
    {
        // Obtener los registros de la tabla rua
        $rua = DB::table('rua')->orderBy('ruaa_id', 'desc')->limit(200)->get();
        return view('procesos.importar', compact('rua'));
    }

    /**
     * Procesa la importación de trámites desde un archivo Excel.
     */
    public function importarExcel(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls',
        ]);

        // Aumentar límites de tiempo y memoria para procesos grandes
        ini_set('max_execution_time', 300); // 5 minutos
        ini_set('memory_limit', '512M');

        // Procesar el archivo Excel y guardar en la tabla rua, fila por fila, solo los campos de la tabla
        $file = $request->file('excel_file');
        $extension = strtolower($file->getClientOriginalExtension());
        $reader = null;
        if ($extension === 'xls') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } else {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        }
        $spreadsheet = $reader->load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        $highestRow = $worksheet->getHighestRow();
        $highestColumn = $worksheet->getHighestColumn();

        // Leer encabezados
        $headerMap = [];
        $headerRow = 1;
        for ($col = 'A'; $col <= $highestColumn; $col++) {
            $header = trim((string)$worksheet->getCell($col . $headerRow)->getValue());
            if ($header) {
                $headerMap[$header] = $col;
            }
            if ($col === $highestColumn) break;
        }

        $required = [
            'ruaa_id', 'codigo_unico', 'fecha_de_inicio', 'nombre_usuario_autorizado', 'cota_de_fuente', 'nombre_fuente', 'estado_tramite'
        ];
        foreach ($required as $req) {
            if (!isset($headerMap[$req])) {
                return redirect()->back()->with('error', "Falta la columna requerida: $req en el archivo Excel. Encabezados detectados: " . implode(', ', array_keys($headerMap)));
            }
        }

        $success = 0;
        $fail = 0;
        $failRows = [];
        for ($row = 2; $row <= $highestRow; $row++) {
            try {
                $ruaa_id = $worksheet->getCell($headerMap['ruaa_id'] . $row)->getValue();
                if (empty($ruaa_id)) continue;
                $data = [
                    'ruaa_id' => $ruaa_id,
                    'codigo_unico' => $worksheet->getCell($headerMap['codigo_unico'] . $row)->getValue(),
                    'fecha_de_inicio' => $worksheet->getCell($headerMap['fecha_de_inicio'] . $row)->getValue(),
                    'nombre_usuario_autorizado' => $worksheet->getCell($headerMap['nombre_usuario_autorizado'] . $row)->getValue(),
                    'cota_de_fuente' => $worksheet->getCell($headerMap['cota_de_fuente'] . $row)->getValue(),
                    'nombre_fuente' => $worksheet->getCell($headerMap['nombre_fuente'] . $row)->getValue(),
                    'estado_tramite' => $worksheet->getCell($headerMap['estado_tramite'] . $row)->getValue(),
                    'updated_at' => now(),
                ];
                // Si es nuevo, poner created_at
                if (!DB::table('rua')->where('ruaa_id', $ruaa_id)->exists()) {
                    $data['created_at'] = now();
                }
                DB::table('rua')->updateOrInsert(['ruaa_id' => $ruaa_id], $data);
                $success++;
            } catch (\Throwable $e) {
                $fail++;
                $failRows[] = $row;
                \Log::error('Error fila ' . $row . ': ' . $e->getMessage());
            }
        }
        $msg = "Importación finalizada. Filas exitosas: $success. Filas con error: $fail.";
        if ($fail > 0) {
            $msg .= " Revisar log para detalles de filas fallidas.";
        }
        return redirect()->back()->with('success', $msg);
    }
}

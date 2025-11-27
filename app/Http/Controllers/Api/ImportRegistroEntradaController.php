<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\RegistroEntrada;
use App\Models\Models\Usuario;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportRegistroEntradaController extends Controller
{
    /**
     * POST /api/cargar-entradas
     * Recibe un Excel con columnas:
     *  - A: local  -> se inserta en local_id
     *  - B: codigo -> se inserta en codigo_barra
     * El backend pone fecha_creacion = now().
     */
    public function importar(Request $request)
    {
        // 1) Validar token (igual que en otros endpoints)
        $authHeader = $request->header('Authorization');

        if (! $authHeader) {
            return response()->json(['message' => 'Token no enviado'], 401);
        }

        $token = str_starts_with($authHeader, 'Bearer ')
            ? substr($authHeader, 7)
            : $authHeader;

        $usuario = Usuario::where('api_token', $token)->first();

        if (! $usuario) {
            return response()->json(['message' => 'Token inválido'], 401);
        }

        // 2) Validar que venga un archivo
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls,csv',
        ], [
            'archivo.required' => 'Debe enviar un archivo.',
            'archivo.mimes'    => 'El archivo debe ser Excel (.xlsx, .xls) o CSV.',
        ]);

        $file = $request->file('archivo');

        // 3) Leer el Excel con PhpSpreadsheet
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet       = $spreadsheet->getActiveSheet();

        $highestRow  = $sheet->getHighestRow(); // última fila con datos

        $insertados = 0;
        $saltados   = 0;

        // Asumimos encabezados en la fila 1: "local" | "codigo"
        // Empezamos desde la fila 2
        for ($row = 2; $row <= $highestRow; $row++) {
            $local      = $sheet->getCell('A' . $row)->getValue();
            $codigo     = $sheet->getCell('B' . $row)->getValue();

            // Saltar filas vacías
            if ($local === null && $codigo === null) {
                $saltados++;
                continue;
            }

            // Puedes limpiar / castear si es necesario
            $localId    = (int) $local;
            $codigoBar  = trim((string) $codigo);

            if ($localId <= 0 || $codigoBar === '') {
                $saltados++;
                continue;
            }

            // Opcional: evitar duplicados (mismo local_id + codigo_barra)
            $existe = RegistroEntrada::where('local_id', $localId)
                ->where('codigo_barra', $codigoBar)
                ->exists();

            if ($existe) {
                $saltados++;
                continue;
            }

            RegistroEntrada::create([
                'local_id'                    => $localId,
                'codigo_barra'                => $codigoBar,
                'fecha_creacion'              => Carbon::now(),
                'estado'                      => null,
                'fecha_asistencia'            => null,
                'Usuario_registra_asistencia' => null,
            ]);

            $insertados++;
        }

        return response()->json([
            'message'    => 'Importación finalizada',
            'insertados' => $insertados,
            'saltados'   => $saltados,
            'total_filas_procesadas' => ($highestRow - 1),
        ]);
    }
}

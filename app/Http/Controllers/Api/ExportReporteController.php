<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\Local;
use App\Models\Models\RegistroEntrada;
use App\Models\Models\Usuario;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportReporteController extends Controller
{

    private function checkToken(Request $request): ?Usuario
    {
        $authHeader = $request->header('Authorization');

        if (! $authHeader) {
            return null;
        }

        $token = str_starts_with($authHeader, 'Bearer ')
            ? substr($authHeader, 7)
            : $authHeader;

        return Usuario::where('api_token', $token)->first();
    }

    public function resumenLocalesExcel(Request $request)
    {
        $usuario = $this->checkToken($request);
        if (! $usuario) {
            return response()->json(['message' => 'Token inválido o no enviado'], 401);
        }

        $datos = Local::obtenerResumenTodos(); // ya lo tienes hecho

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Resumen Locales');

        $sheet->setCellValue('A1', 'cod_local');
        $sheet->setCellValue('B1', 'nombre_sucursal');
        $sheet->setCellValue('C1', 'total_registros');
        $sheet->setCellValue('D1', 'total_asistieron');
        $sheet->setCellValue('E1', 'total_pendientes');

        $rowNum = 2;
        foreach ($datos as $row) {
            $sheet->setCellValue('A' . $rowNum, $row['cod_local']);
            $sheet->setCellValue('B' . $rowNum, $row['nombre_sucursal']);
            $sheet->setCellValue('C' . $rowNum, $row['total_registros']);
            $sheet->setCellValue('D' . $rowNum, $row['total_asistieron']);
            $sheet->setCellValue('E' . $rowNum, $row['total_pendientes']);
            $rowNum++;
        }

        $fileName = 'resumen_locales_' . now()->format('Ymd_His') . '.xlsx';
        $writer   = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function resumenLocalExcel(Request $request, int $codLocal)
    {
        $usuario = $this->checkToken($request);
        if (! $usuario) {
            return response()->json(['message' => 'Token inválido o no enviado'], 401);
        }

        $row = Local::obtenerResumenPorCodigo($codLocal);

        if (! $row) {
            return response()->json(['message' => 'Local no encontrado'], 404);
        }

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Resumen Local');


        $sheet->setCellValue('A1', 'cod_local');
        $sheet->setCellValue('B1', 'nombre_sucursal');
        $sheet->setCellValue('C1', 'total_registros');
        $sheet->setCellValue('D1', 'total_asistieron');
        $sheet->setCellValue('E1', 'total_pendientes');

        $sheet->setCellValue('A2', $row['cod_local']);
        $sheet->setCellValue('B2', $row['nombre_sucursal']);
        $sheet->setCellValue('C2', $row['total_registros']);
        $sheet->setCellValue('D2', $row['total_asistieron']);
        $sheet->setCellValue('E2', $row['total_pendientes']);

        $fileName = 'resumen_local_' . $codLocal . '_' . now()->format('Ymd_His') . '.xlsx';
        $writer   = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function pendientesExcel(Request $request)
    {
        $usuario = $this->checkToken($request);
        if (! $usuario) {
            return response()->json(['message' => 'Token inválido o no enviado'], 401);
        }

        $registros = RegistroEntrada::obtenerPendientes(); // ya lo definimos en el modelo

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Pendientes');

        $sheet->setCellValue('A1', 'local_id');
        $sheet->setCellValue('B1', 'codigo_barra');
        $sheet->setCellValue('C1', 'fecha_creacion');
        $sheet->setCellValue('D1', 'estado');
        $sheet->setCellValue('E1', 'fecha_asistencia');
        $sheet->setCellValue('F1', 'Usuario_registra_asistencia');

        $rowNum = 2;
        foreach ($registros as $r) {
            $sheet->setCellValue('A' . $rowNum, $r['local_id']);
            $sheet->setCellValue('B' . $rowNum, $r['codigo_barra']);
            $sheet->setCellValue('C' . $rowNum, $r['fecha_creacion']);
            $sheet->setCellValue('D' . $rowNum, $r['estado']);
            $sheet->setCellValue('E' . $rowNum, $r['fecha_asistencia']);
            $sheet->setCellValue('F' . $rowNum, $r['Usuario_registra_asistencia']);
            $rowNum++;
        }

        $fileName = 'pendientes_' . now()->format('Ymd_His') . '.xlsx';
        $writer   = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }


    public function pendientesPorLocalExcel(Request $request, int $localId)
    {
        $usuario = $this->checkToken($request);
        if (! $usuario) {
            return response()->json(['message' => 'Token inválido o no enviado'], 401);
        }

        $registros = RegistroEntrada::obtenerPendientes($localId);

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Pendientes Local ' . $localId);

        $sheet->setCellValue('A1', 'local_id');
        $sheet->setCellValue('B1', 'codigo_barra');
        $sheet->setCellValue('C1', 'fecha_creacion');
        $sheet->setCellValue('D1', 'estado');
        $sheet->setCellValue('E1', 'fecha_asistencia');
        $sheet->setCellValue('F1', 'Usuario_registra_asistencia');

        $rowNum = 2;
        foreach ($registros as $r) {
            $sheet->setCellValue('A' . $rowNum, $r['local_id']);
            $sheet->setCellValue('B' . $rowNum, $r['codigo_barra']);
            $sheet->setCellValue('C' . $rowNum, $r['fecha_creacion']);
            $sheet->setCellValue('D' . $rowNum, $r['estado']);
            $sheet->setCellValue('E' . $rowNum, $r['fecha_asistencia']);
            $sheet->setCellValue('F' . $rowNum, $r['Usuario_registra_asistencia']);
            $rowNum++;
        }

        $fileName = 'pendientes_local_' . $localId . '_' . now()->format('Ymd_His') . '.xlsx';
        $writer   = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function asistidosExcel(Request $request)
    {
        $usuario = $this->checkToken($request);
        if (! $usuario) {
            return response()->json(['message' => 'Token inválido o no enviado'], 401);
        }

        $registros = RegistroEntrada::obtenerAsistidos();

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Asistidos');

        $sheet->setCellValue('A1', 'local_id');
        $sheet->setCellValue('B1', 'codigo_barra');
        $sheet->setCellValue('C1', 'fecha_creacion');
        $sheet->setCellValue('D1', 'estado');
        $sheet->setCellValue('E1', 'fecha_asistencia');
        $sheet->setCellValue('F1', 'Usuario_registra_asistencia');

        $rowNum = 2;
        foreach ($registros as $r) {
            $sheet->setCellValue('A' . $rowNum, $r['local_id']);
            $sheet->setCellValue('B' . $rowNum, $r['codigo_barra']);
            $sheet->setCellValue('C' . $rowNum, $r['fecha_creacion']);
            $sheet->setCellValue('D' . $rowNum, $r['estado']);
            $sheet->setCellValue('E' . $rowNum, $r['fecha_asistencia']);
            $sheet->setCellValue('F' . $rowNum, $r['Usuario_registra_asistencia']);
            $rowNum++;
        }

        $fileName = 'asistidos_' . now()->format('Ymd_His') . '.xlsx';
        $writer   = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function asistidosPorLocalExcel(Request $request, int $localId)
    {
        $usuario = $this->checkToken($request);
        if (! $usuario) {
            return response()->json(['message' => 'Token inválido o no enviado'], 401);
        }

        $registros = RegistroEntrada::obtenerAsistidos($localId);

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Asistidos Local ' . $localId);

        $sheet->setCellValue('A1', 'local_id');
        $sheet->setCellValue('B1', 'codigo_barra');
        $sheet->setCellValue('C1', 'fecha_creacion');
        $sheet->setCellValue('D1', 'estado');
        $sheet->setCellValue('E1', 'fecha_asistencia');
        $sheet->setCellValue('F1', 'Usuario_registra_asistencia');

        $rowNum = 2;
        foreach ($registros as $r) {
            $sheet->setCellValue('A' . $rowNum, $r['local_id']);
            $sheet->setCellValue('B' . $rowNum, $r['codigo_barra']);
            $sheet->setCellValue('C' . $rowNum, $r['fecha_creacion']);
            $sheet->setCellValue('D' . $rowNum, $r['estado']);
            $sheet->setCellValue('E' . $rowNum, $r['fecha_asistencia']);
            $sheet->setCellValue('F' . $rowNum, $r['Usuario_registra_asistencia']);
            $rowNum++;
        }

        $fileName = 'asistidos_local_' . $localId . '_' . now()->format('Ymd_His') . '.xlsx';
        $writer   = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}

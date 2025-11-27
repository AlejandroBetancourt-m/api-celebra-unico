<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\Local;
use App\Models\Models\Usuario;
use Illuminate\Http\Request;

class ResumenAsistenciaController extends Controller
{
    /**
     * GET /api/resumen-locales
     * Resumen de todos los locales.
     */
    public function resumenTodos(Request $request)
    {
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

        $resumen = Local::obtenerResumenTodos();

        return response()->json($resumen);
    }

    /**
     * GET /api/resumen-local/{codLocal}
     * Resumen para un local específico, usando cod_local.
     */
    public function resumenPorCodigo(Request $request, int $codLocal)
    {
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

        // 👉 AQUÍ usamos el modelo, no queries directas
        $resumen = Local::obtenerResumenPorCodigo($codLocal);

        if (! $resumen) {
            return response()->json([
                'message' => 'Local no encontrado',
            ], 404);
        }

        return response()->json($resumen);
    }
}

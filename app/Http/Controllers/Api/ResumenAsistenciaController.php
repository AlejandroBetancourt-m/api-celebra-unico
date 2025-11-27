<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\Local;
use App\Models\Models\Usuario;
use Illuminate\Http\Request;

class ResumenAsistenciaController extends Controller
{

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

        $resumen = Local::obtenerResumenPorCodigo($codLocal);

        if (! $resumen) {
            return response()->json([
                'message' => 'Local no encontrado',
            ], 404);
        }

        return response()->json($resumen);
    }
}

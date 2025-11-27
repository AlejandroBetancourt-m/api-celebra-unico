<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Models\RegistroEntrada;
use App\Models\Models\Usuario;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RegistroEntradaController extends Controller
{
    public function marcarAsistencia(Request $request)
    {
        $authHeader = $request->header('Authorization');

        if (! $authHeader) {
            return response()->json(['message' => 'Token no enviado'], 401);
        }

        if (str_starts_with($authHeader, 'Bearer ')) {
            $token = substr($authHeader, 7);
        } else {
            $token = $authHeader;
        }

        $usuario = Usuario::where('api_token', $token)->first();

        if (! $usuario) {
            return response()->json(['message' => 'Token inválido'], 401);
        }

        $data = $request->validate([
            'local_id'     => 'required|integer',
            'codigo_barra' => 'required|numeric',
        ]);

        $registro = RegistroEntrada::where('local_id', $data['local_id'])
            ->where('codigo_barra', $data['codigo_barra'])
            ->first();

        if (! $registro) {
            return response()->json([
                'message' => 'Entrada no encontrada para este local y código de barra',
            ], 404);
        }

        if ($registro->estado === 'Asiste') {
            return response()->json([
                'message'  => 'El codigo se encuentra registrado.',
                'registro' => $registro,
            ], 409); // 409 = Conflict
        }

        $registro->estado                      = 'Asiste';
        $registro->fecha_asistencia            = Carbon::now();
        $registro->Usuario_registra_asistencia = $usuario->rut;
        $registro->save();

        return response()->json([
            'message'  => 'Asistencia registrada correctamente',
            'registro' => $registro,
        ]);
    }

    public function pendientes(Request $request)
    {
        $usuario = $this->checkToken($request);
        if (! $usuario) {
            return response()->json(['message' => 'Token inválido o no enviado'], 401);
        }

        $registros = RegistroEntrada::obtenerPendientes();

        return response()->json($registros);
    }

    /**
     * GET /api/registros/pendientes/{localId}
     * Trae registros pendientes filtrados por local_id.
     */
    public function pendientesPorLocal(Request $request, int $localId)
    {
        $usuario = $this->checkToken($request);
        if (! $usuario) {
            return response()->json(['message' => 'Token inválido o no enviado'], 401);
        }

        $registros = RegistroEntrada::obtenerPendientes($localId);

        return response()->json($registros);
    }

    /**
     * GET /api/registros/asistidos
     * Trae TODOS los registros con estado 'Asiste'.
     */
    public function asistidos(Request $request)
    {
        $usuario = $this->checkToken($request);
        if (! $usuario) {
            return response()->json(['message' => 'Token inválido o no enviado'], 401);
        }

        $registros = RegistroEntrada::obtenerAsistidos();

        return response()->json($registros);
    }

    /**
     * GET /api/registros/asistidos/{localId}
     * Trae registros asistidos filtrados por local_id.
     */
    public function asistidosPorLocal(Request $request, int $localId)
    {
        $usuario = $this->checkToken($request);
        if (! $usuario) {
            return response()->json(['message' => 'Token inválido o no enviado'], 401);
        }

        $registros = RegistroEntrada::obtenerAsistidos($localId);

        return response()->json($registros);
    }

    /**
     * Helper privado para validar el token y devolver el usuario.
     */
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
}

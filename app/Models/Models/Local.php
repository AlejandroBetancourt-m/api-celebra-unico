<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Models\RegistroEntrada;

class Local extends Model
{
    protected $connection = 'sqlsrv_celebra_unico';
    protected $table      = 'Locales';
    protected $primaryKey = 'id';
    public $timestamps    = false;

    protected $fillable = [
        'nombre_sucursal',
        'cod_local',
    ];

    public function registros()
    {
        return $this->hasMany(RegistroEntrada::class, 'local_id', 'id');
    }

    /**
     * Resumen de TODOS los locales.
     * Devuelve: cod_local, nombre_sucursal, total_registros, total_asistieron, total_pendientes
     */
    public static function obtenerResumenTodos(): array
    {
        $rows = self::query()
            ->select('Locales.cod_local', 'Locales.nombre_sucursal')
            ->selectRaw('COUNT(RE.id) AS total_registros')
            ->selectRaw("SUM(CASE WHEN RE.estado = 'Asiste' THEN 1 ELSE 0 END) AS total_asistieron")
            ->leftJoin('REGISTRO_ENTRADA AS RE', 'RE.local_id', '=', 'Locales.id')
            ->groupBy('Locales.cod_local', 'Locales.nombre_sucursal')
            ->orderBy('Locales.nombre_sucursal')
            ->get();

        return $rows->map(function ($row) {
            $row->total_registros  = (int) $row->total_registros;
            $row->total_asistieron = (int) $row->total_asistieron;
            $row->total_pendientes = $row->total_registros - $row->total_asistieron;
            return $row;
        })->toArray();
    }

    /**
     * Resumen para un local específico por cod_local.
     */
    public static function obtenerResumenPorCodigo(int $codLocal): ?array
    {
        $row = self::query()
            ->select('Locales.cod_local', 'Locales.nombre_sucursal')
            ->selectRaw('COUNT(RE.id) AS total_registros')
            ->selectRaw("SUM(CASE WHEN RE.estado = 'Asiste' THEN 1 ELSE 0 END) AS total_asistieron")
            ->leftJoin('REGISTRO_ENTRADA AS RE', 'RE.local_id', '=', 'Locales.id')
            ->where('Locales.cod_local', $codLocal)
            ->groupBy('Locales.cod_local', 'Locales.nombre_sucursal')
            ->first();

        if (! $row) {
            return null;
        }

        $row->total_registros  = (int) $row->total_registros;
        $row->total_asistieron = (int) $row->total_asistieron;
        $row->total_pendientes = $row->total_registros - $row->total_asistieron;

        return $row->toArray();
    }
}

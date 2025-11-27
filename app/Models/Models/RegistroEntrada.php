<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroEntrada extends Model
{
    protected $connection = 'sqlsrv_celebra_unico';
    protected $table      = 'REGISTRO_ENTRADA';
    protected $primaryKey = 'id';
    public $timestamps    = false;

    protected $fillable = [
        'local_id',
        'codigo_barra',
        'fecha_creacion',
        'estado',
        'fecha_asistencia',
        'Usuario_registra_asistencia',
    ];

    public static function obtenerPendientes(?int $localId = null): array
    {
        $query = self::query()
            ->whereNull('estado');

        if ($localId !== null) {
            $query->where('local_id', $localId);
        }

        return $query
            ->orderBy('local_id')
            ->orderBy('codigo_barra')
            ->get()
            ->toArray();
    }

    public static function obtenerAsistidos(?int $localId = null): array
    {
        $query = self::query()
            ->where('estado', 'Asiste');

        if ($localId !== null) {
            $query->where('local_id', $localId);
        }

        return $query
            ->orderBy('local_id')
            ->orderBy('codigo_barra')
            ->get()
            ->toArray();
    }
}

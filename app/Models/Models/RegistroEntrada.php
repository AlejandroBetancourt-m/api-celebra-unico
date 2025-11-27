<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroEntrada extends Model
{
    protected $connection = 'sqlsrv_celebra_unico';
    protected $table = 'REGISTRO_ENTRADA';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'local_id',
        'codigo_barra',
        'fecha_creacion',
        'estado',
        'fecha_asistencia',
        'Usuario_registra_asistencia',
    ];
}

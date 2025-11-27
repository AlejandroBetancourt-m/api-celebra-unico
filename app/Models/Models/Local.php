<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;

class Local extends Model
{
    protected $connection = 'sqlsrv_celebra_unico';
    protected $table = 'Locales';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nombre_sucursal',
        'cod_local',
    ];
}

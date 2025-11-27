<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class Usuario extends Model
{
    protected $connection = 'sqlsrv_celebra_unico';
    protected $table = 'Usuarios';
    protected $primaryKey = 'id';
    public $timestamps = false; 

    protected $fillable = [
        'rut',
        'nombre',
        'apellido',
        'contrasena',
        'api_token',
    ];

    public function setContrasena(string $contrasena): void
    {
        $this->contrasena = Hash::make($contrasena);
    }

    public function generateToken(): string
    {
        $this->api_token = Str::random(60);
        $this->save();

        return $this->api_token;
    }
}

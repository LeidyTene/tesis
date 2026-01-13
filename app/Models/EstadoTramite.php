<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoTramite extends Model
{
    protected $table = 'estados_tramite';
    protected $primaryKey = 'id_estado';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
    ];
}

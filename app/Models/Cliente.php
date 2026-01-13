<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $primaryKey = 'id_cliente';
    public $timestamps = false;
    
    protected $fillable = [
        'nombre_completo',
        'documento',
        'telefono',
        'email',
        'direccion',
    ];

    // No agregar columnas inexistentes al modelo
    protected $appends = [];

    public function tramites(): HasMany
    {
        return $this->hasMany(Tramite::class, 'id_cliente', 'id_cliente');
    }
}

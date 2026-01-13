<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tramite extends Model
{
    use HasFactory;

    protected $table = 'tramite';
    protected $primaryKey = 'id_tramite';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'correlativo',
        'anio',
        'id_cliente',
        'id_tipo_tramite',
        'fecha_solicitud',
        'observaciones',
        'id_estado',
        'id_usuario_registro',
        'fecha_registro',
        'categoria',
    ];

    protected $casts = [
        'fecha_solicitud' => 'date',
        'fecha_registro' => 'datetime',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario_registro', 'id_usuario');
    }

    public function requisitos()
    {
        return $this->belongsToMany(
            Requisito::class,
            'requisito_tipo_tramite',
            'id_tramite',
            'id_requisito',
            'id_tramite',
            'id_requisito'
        );
    }

    public function tipoTramite()
    {
        return $this->belongsTo(TipoTramite::class, 'id_tipo_tramite', 'id_tipo');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoTramite::class, 'id_estado', 'id_estado');
    }
}


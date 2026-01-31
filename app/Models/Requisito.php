<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Requisito extends Model
{
    use HasFactory;

    protected $table = 'requisitos';
    protected $primaryKey = 'id_requisito';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'id_requisito',
        'nombre',
        'descripcion',
    ];

    public function tramites()
    {
        return $this->belongsToMany(
            Tramite::class,
            'tramite_requisitos',
            'id_requisito',
            'id_tramite',
            'id_requisito',
            'id_tramite'
        );
    }
}

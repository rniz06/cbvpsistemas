<?php

namespace App\Models\Cca\Servicios;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class Acontecimiento extends Model implements Auditable
{
    use SoftDeletes, \OwenIt\Auditing\Auditable;

    protected $table = "CCA_acontecimientos";

    protected $primaryKey = 'id_acontecimiento';

    protected $fillable = [
        'acontecimiento',
        'activo',
    ];

    protected $casts = [
        'activo'   => 'boolean',
    ];

    public function servicios()
    {
        return $this->hasMany(Existente::class, 'acontecimiento_id', 'id_acontecimiento');
    }

    /**
     * Se implementa funcion para filtrar solo los registros activo=true.
     */
    public function scopeActivo(Builder $query): void
    {
        $query->where('activo', true);
    }
}

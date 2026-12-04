<?php

namespace App\Services\Materiales\EquipoHidraulico;

use App\Models\Materiales\EquipoHidraulico\Hidraulico;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HidraulicoService
{
    public function darDeBaja(int $id_hidraulico, string $motivo) : Hidraulico
    {
        return DB::transaction(function () use ($id_hidraulico, $motivo) {

            $hidraulico = Hidraulico::query()
                ->lockForUpdate()
                ->findOrFail($id_hidraulico);

            # Validar si ya está dado de baja
            if (!$hidraulico->operatividad_id === 2) { # 2=BAJA
                throw ValidationException::withMessages([
                    'set' => 'Este set ya se encuentra dado de baja.',
                ]);
            }

            # Ejecutar baja
            $hidraulico->update([
                'operativo'       => false, # 0=FALSE->BAJA
                'operatividad_id' => 2, # 2=BAJA
                'actualizadoPor'  => auth()->id()
            ]);

            $hidraulico->comentarios->create([
                'comentario'    => $motivo,
                'hidraulico_id' => $hidraulico->id_hidraulico,
                'accion_id'     => 4, # 4=DAR DE BAJA
                'creadoPor'     => auth()->id()
            ]);

            return $hidraulico;
        });
    }
}

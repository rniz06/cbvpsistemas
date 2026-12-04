<?php

namespace App\Livewire\Materiales\EquipoHidraulico;

use App\Models\Materiales\Accion;
use App\Models\Materiales\EquipoHidraulico\Comentario;
use App\Models\Materiales\EquipoHidraulico\Herramienta;
use App\Models\Materiales\EquipoHidraulico\Herramienta\Comentario as HerramientaComentario;
use App\Models\Materiales\EquipoHidraulico\Hidraulico;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;

class AgregarAccion extends Component
{
    public $hidraulico_id;
    public $accion_id = '';
    public $compania_id = '';
    public $comentario = '';

    protected function rules()
    {
        return [
            'hidraulico_id' => ['required', Rule::exists(Hidraulico::class, 'id_hidraulico')],
            'accion_id' => ['required', Rule::exists(Accion::class, 'id_accion')],
            'comentario' => ['required', 'string', 'max:65535'],
        ];
    }

    public function mount($hidraulico_id)
    {
        $this->hidraulico_id = $hidraulico_id;
    }

    public function guardar()
    {
        $this->validate();

        DB::transaction(function () {
            $hidraulico = Hidraulico::findOrFail($this->hidraulico_id);

            switch ($this->accion_id) {
                case 1:
                    $hidraulico->update([
                        'operatividad_id' => 1,
                    ]);
                    break;

                case 2:
                    $hidraulico->update([
                        'operatividad_id' => 0,
                    ]);
                    break;

                case 4:
                    $hidraulico->update([
                        'operativo'       => false,
                        'operatividad_id' => 2,
                    ]);

                    $herramientas = Herramienta::where(
                        'hidraulico_id',
                        $hidraulico->id_hidraulico
                    )->get(['id_hidraulico_herr']);

                    foreach ($herramientas as $h) {
                        $h->update([
                            'operativo'       => false,
                            'operatividad_id' => 2,
                        ]);

                        HerramientaComentario::create([
                            'herramienta_id' => $h->id_hidraulico_herr,
                            'accion_id'      => $this->accion_id,
                            'comentario'     => $this->comentario,
                            'creadoPor'      => Auth::id(),
                        ]);
                    }
                    break;
            }

            Comentario::create([
                'hidraulico_id' => $this->hidraulico_id,
                'accion_id'     => $this->accion_id,
                'comentario'    => $this->comentario,
                'creadoPor'     => Auth::id(),
            ]);
        });

        session()->flash('success', 'Comentario Guardado Exitosamente!');

        $this->redirectRoute('materiales.hidraulicos.show', [
            'hidraulico' => $this->hidraulico_id,
        ]);
    }

    public function render()
    {
        return view('livewire.materiales.equipo-hidraulico.agregar-accion');
    }
}

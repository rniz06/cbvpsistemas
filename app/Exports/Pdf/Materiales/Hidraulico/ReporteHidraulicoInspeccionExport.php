<?php

namespace App\Exports\Pdf\Materiales\Hidraulico;

use App\Models\Vistas\Materiales\VtHidraulico;
use App\Models\Vistas\Materiales\VtHidraulicoComentario;
use App\Models\Vistas\Materiales\VtHidraulicoHerr;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ReporteHidraulicoInspeccionExport
{
    protected $id_hidraulico, $hidraulico, $comentarios, $herramientas;

    public function __construct($id_hidraulico)
    {
        $this->id_hidraulico = $id_hidraulico;
        $this->hidraulico    = VtHidraulico::findOrFail($id_hidraulico);
        $this->herramientas  = VtHidraulicoHerr::select('id_hidraulico_herr', 'tipo', 'marca', 'modelo', 'motor', 'operatividad')
            ->where('operativo', 1) // Filtrar por operativos
            ->whereIn('operatividad_id', [0, 1]) // 0=operativo 1=inoperativo 2=baja->este se omite del listado
            ->where('hidraulico_id', $this->id_hidraulico)
            ->orderBy('tipo', 'asc')
            ->get();
        $this->comentarios = VtHidraulicoComentario::select('comentario', 'accion', 'compania', 'nombrecompleto', 'created_at')
            ->where('hidraulico_id', $id_hidraulico)
            ->orderByDesc('created_at')
            ->limit(2)
            ->get();
    }

    public function download()
    {
        $usuario = Auth::user();
        $fechaYhora = now();
        $pdf = Pdf::loadView('materiales.equipo-hidraulico.pdf.reporte-hidraulico-inspeccion', [
            'hidraulico'   => $this->hidraulico,
            'herramientas' => $this->herramientas,
            'comentarios'  => $this->comentarios,
            'fechaYhora'   => $fechaYhora,
            'usuario'      => $usuario
        ]);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'Ficha Hidraulico DMM-CBVP.pdf');
    }
}

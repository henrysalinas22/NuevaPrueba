<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Empleado;

class EmpleadoReporte extends Component
{
    use WithPagination;

    // Propiedades de filtrado
    public $mes = '';
    public $anio = '';
    public $salario_min = '';
    public $salario_max = '';
    public $departamento = '';
    public $cargo = '';

    protected $paginationTheme = 'bootstrap';

    // Reiniciar paginación al cambiar cualquier filtro
    public function updatingFilters()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Empleado::query();

        // Filtros de fecha
        if ($this->mes) {
            $query->whereMonth('created_at', $this->mes);
        }
        if ($this->anio) {
            $query->whereYear('created_at', $this->anio);
        }

        // Filtros de rango salarial
        if ($this->salario_min) {
            $query->where('salario_dev', '>=', $this->salario_min);
        }
        if ($this->salario_max) {
            $query->where('salario_dev', '<=', $this->salario_max);
        }

        // Filtros de estructura organizacional
        if ($this->departamento) {
            $query->where('departamento', 'LIKE', '%' . $this->departamento . '%');
        }
        if ($this->cargo) {
            $query->where('cargo', 'LIKE', '%' . $this->cargo . '%');
        }

        //Obtener listas únicas para los selectores de la vista
        $departamentos = Empleado::select('departamento')->whereNotNull('departamento')->distinct()->pluck('departamento');
        $cargos = Empleado::select('cargo')->whereNotNull('cargo')->distinct()->pluck('cargo');
        $anios = Empleado::selectRaw('YEAR(created_at) as anio')->distinct()->orderBy('anio', 'desc')->pluck('anio');

        return view('livewire.empleado-reporte', [
            'empleados' => $query->orderBy('created_at', 'desc')->paginate(10),
        'listaDepartamentos' => $departamentos,
            'listaCargos' => $cargos,
            'listaAnios' => $anios
        ]);
    }
}


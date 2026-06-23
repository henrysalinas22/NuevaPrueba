<?php

namespace App\Exports;

use App\Models\Empleado;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmpleadosExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    protected $filtros;

    public function __construct(array $filtros)
    {
        $this->filtros = $filtros;
    }

    public function query()
    {
        $query = Empleado::query();

        if (!empty($this->filtros['mes'])) $query->whereMonth('created_at', $this->filtros['mes']);
        if (!empty($this->filtros['anio'])) $query->whereYear('created_at', $this->filtros['anio']);
        if (!empty($this->filtros['salario_min'])) $query->where('salario_dev', '>=', $this->filtros['salario_min']);
        if (!empty($this->filtros['salario_max'])) $query->where('salario_dev', '<=', $this->filtros['salario_max']);
        if (!empty($this->filtros['departamento'])) $query->where('departamento', $this->filtros['departamento']);

        return $query;
    }

    public function headings(): array
    {
        return [
            'ID', 'Empleado', 'Departamento', 'Cargo', 'Salario Devengado', 'Descuento ISSS', 'Descuento AFP', 'Retención Renta', 'Salario Neto Liquido'
        ];
    }

    public function map($empleado): array
    {
        return [
            $empleado->id,
            $empleado->nombre . ' ' . $empleado->apellido,
            $empleado->departamento,
            $empleado->cargo,
            $empleado->salario_dev,
            $empleado->isss,
            $empleado->afp,
            $empleado->renta,
            $empleado->salario_neto,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '198754']]],
        ];
    }
}
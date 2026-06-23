<div class="row">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-filter-square me-2"></i>Filtros Avanzados</h5>
            
            <div class="mb-3">
                <label class="form-label font-monospace small">Año</label>
                <select wire:model.live="anio" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    @foreach($listaAnios as $a)
                        <option value="{{ $a }}">{{ $a }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label font-monospace small">Mes</label>
                <select wire:model.live="mes" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    @foreach(range(1, 12) as $m)
                        <option value="{{ sprintf('%02d', $m) }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label font-monospace small">Departamento</label>
                <select wire:model.live="departamento" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    @foreach($listaDepartamentos as $dep)
                        <option value="{{ $dep }}">{{ $dep }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label font-monospace small">Rango de Salario ($)</label>
                <div class="input-group input-group-sm mb-2">
                    <span class="input-group-text">Min</span>
                    <input type="number" wire:model.live="salario_min" class="form-control" placeholder="0.00">
                </div>
                <div class="input-group input-group-sm">
                    <span class="input-group-text">Max</span>
                    <input type="number" wire:model.live="salario_max" class="form-control" placeholder="2000.00">
                </div>
            </div>

            <a href="{{ route('empleados.excel', ['mes'=>$mes, 'anio'=>$anio, 'salario_min'=>$salario_min, 'salario_max'=>$salario_max, 'departamento'=>$departamento]) }}" class="btn btn-success btn-sm w-100 mt-2">
                <i class="bi bi-file-earmark-excel me-1"></i> Exportar a Excel
            </a>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card shadow-sm border-0 p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Empleado / Cargo</th>
                            <th>Salario Devengado</th>
                            <th>ISSS</th>
                            <th>AFP</th>
                            <th>Renta</th>
                            <th>Neto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($empleados as $emp)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $emp->nombre }} {{ $emp->apellido }}</div>
                                <small class="text-muted">{{ $emp->departamento }} | {{ $emp->cargo }}</small>
                            </td>
                            <td>${{ number_format($emp->salario_dev, 2) }}</td>
                            <td class="text-danger">-${{ number_format($emp->isss, 2) }}</td>
                            <td class="text-danger">-${{ number_format($emp->afp, 2) }}</td>
                            <td class="text-danger">-${{ number_format($emp->renta, 2) }}</td>
                            <td class="fw-bold text-success">${{ number_format($emp->salario_neto, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No se encontraron registros históricos bajo estos criterios.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $empleados->links() }}
            </div>
        </div>
    </div>
</div>
@extends('home')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-dark m-0">Historial y Reportes de Planilla</h3>
        <a href="{{ route('empleados.dashboard') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-speedometer2 me-1"></i> Ver Dashboard
        </a>
    </div>
    <hr>

    <livewire:empleado-reporte />
</div>
@endsection
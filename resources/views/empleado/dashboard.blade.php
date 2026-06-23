@extends('home')

@section('content')
<div class="container mt-4">
    <h3 class="fw-bold mb-4">Dashboard de Gestión de Planillas</h3>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 p-4">
                <h5 class="card-title text-center fw-semibold mb-3">Distribución de Retenciones Globales ($)</h5>
                <div style="max-height: 300px; position: relative;">
                    <canvas id="canvasDescuentos"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 p-4">
                <h5 class="card-title text-center fw-semibold mb-3">Estructura Salarial de la Empresa</h5>
                <div style="max-height: 300px; position: relative;">
                    <canvas id="canvasSalarios"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Gráfico de Pastel (Retenciones)
    new Chart(document.getElementById('canvasDescuentos'), {
        type: 'pie',
        data: {
            labels: {!! json_encode(array_keys($totalesDescuentos)) !!},
            datasets: [{
                data: {!! json_encode(array_values($totalesDescuentos)) !!},
                backgroundColor: ['#fd7e14', '#0d6efd', '#dc3545']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Gráfico de Barras (Salarios)
    new Chart(document.getElementById('canvasSalarios'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($distribucionSalarios)) !!},
            datasets: [{
                label: 'Colaboradores',
                data: {!! json_encode(array_values($distribucionSalarios)) !!},
                backgroundColor: '#198754'
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
</script>
@endsection
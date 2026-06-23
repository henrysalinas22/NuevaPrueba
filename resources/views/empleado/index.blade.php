@extends('home')

@section('content')
<div class="row">
    <div class="col-md-2"></div>
    <div class="col-md-8">
        <br>
        <h3>Lista de empleados en planilla</h3>
        <br>
        <!-- Button trigger modal - Nuevo Empleado
  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#create">
   Nuevo
  </button>-->


        <div class="d-flex flex-column flex-md-row justify-content-center align-items-center gap-3 mb-4">
            <!-- Botón Nuevo -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#create">
                <i class="bi bi-plus-circle me-1"></i> Nuevo
            </button>

            <!-- Formulario de búsqueda -->
            <form action="" method="GET" class="d-flex gap-2">
                <input type="text" name="busqueda" value="" class="form-control" placeholder="Buscar...">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Buscar
                </button>
            </form>

            <!-- Enlace Exportar PDF -->
            <a href="{{ route('empleados.pdf') }}" class="btn btn-outline-danger d-inline-flex align-items-center shadow-sm">
                <i class="fas fa-file-pdf me-1"></i> Exportar PDF
            </a>
        </div>
        <!-- Tabla para mostrar Empleados resgitrados -->
        <div class="table-responsive">
            <br>
            <table class="table">
                <thead class="bg-dark text-white">
                    <tr>
                        <th scope="col">Id</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Apellido</th>
                        <th scope="col">Salario Devengado</th>
                        <th scope="col">ISSS</th>
                        <th scope="col">AFP</th>
                        <th scope="col">Renta</th>
                        <th scope="col">Salario Neto</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($empleados as $empleado)
                    <tr class="">
                        <td scope="row"> {{$empleado->id}}</td>
                        <td>{{$empleado->nombre}}</td>
                        <td>{{$empleado->apellido}}</td>
                        <td>{{$empleado->salario_dev}}</td>
                        <td>{{$empleado->isss}}</td>
                        <td>{{$empleado->afp}}</td>
                        <td>{{$empleado->renta}}</td>
                        <td>{{$empleado->salario_neto}}</td>
                        <td>

                            <div class="d-flex justify-content-center gap-2">
                                <!--<button type="button" class="btn btn-success" data-toggle="modal" data-target="#edit{{$empleado->id}}">
                                    Editar
                                </button>
                                <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#delete{{$empleado->id}}">
                                    Eliminar
                                </button>-->

                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#edit{{$empleado->id}}">
                                    Editar</button>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete{{$empleado->id}}">
                                    Eliminar</button>
                            </div>
                        </td>

                    </tr>
                    <!-- Buttons trigger modal - Editar y Eliminar Empleado -->

                    @include('empleado.info', ['empleados' => $empleados])
                    @endforeach
                </tbody>
            </table>

            <div>
                {!!$empleados->links() !!}
            </div>
        </div>
        @include('empleado.create')

        <div class="col-md-2"></div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function () {
    const btnCalcular = document.getElementById('btnCalcularSalario');

    if (btnCalcular) {
        btnCalcular.addEventListener('click', function () {
            const inputSalario = document.getElementById('salario_dev') || document.querySelector('input[name="salario_dev"]');
            
            if (!inputSalario || isNaN(parseFloat(inputSalario.value)) || parseFloat(inputSalario.value) <= 0) {
                alert('Por favor, ingrese un salario devengado válido.');
                return;
            }

            const salarioDev = parseFloat(inputSalario.value);

            const porcIsss = 0.03;   // 3%
            const porcAfp = 0.0725;  // 7.25%
            const porcRenta = 0.10;  // 10%

            const isss = Math.round((salarioDev * porcIsss) * 100) / 100;
            const afp = Math.round((salarioDev * porcAfp) * 100) / 100;
            const renta = Math.round((salarioDev * porcRenta) * 100) / 100;
            const salarioNeto = Math.round((salarioDev - (isss + afp + renta)) * 100) / 100;

            const inputIsss = document.getElementById('isss') || document.querySelector('input[name="isss"]');
            const inputAfp = document.getElementById('afp') || document.querySelector('input[name="afp"]');
            const inputRenta = document.getElementById('renta') || document.querySelector('input[name="renta"]');
            const inputNeto = document.getElementById('salario_neto') || document.querySelector('input[name="salario_neto"]');

            if (inputIsss) inputIsss.value = isss.toFixed(2);
            if (inputAfp) inputAfp.value = afp.toFixed(2);
            if (inputRenta) inputRenta.value = renta.toFixed(2);
            if (inputNeto) inputNeto.value = salarioNeto.toFixed(2);
        });
    }
});
</script>
    @endsection
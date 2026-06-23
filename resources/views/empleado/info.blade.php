
  <!-- Ventana Modal para Editar Empleado -->
<div class="modal fade" id="edit{{$empleado->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content shadow-lg border-0 rounded-3">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="exampleModalLabel">Editar Empleado</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <form action="{{route('home.update',$empleado->id)}}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <small class="text-muted mb-3 d-block">Los descuentos se recalcularán automáticamente al guardar.</small>
          
          <!-- Nombre -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Nombre:</label>
            <input type="text" class="form-control" name="nombre_up" id="nombre_up" value="{{$empleado->nombre}}" required>
          </div>

          <!-- Apellido -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Apellido:</label>
            <input type="text" class="form-control" name="apellido_up" id="apellido_up" value="{{$empleado->apellido}}" required>
          </div>

          <!-- Salario Devengado -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Salario Devengado ($):</label>
            <input type="number" step="0.01" class="form-control" name="salario_dev_up" id="salario_dev_up" value="{{$empleado->salario_dev}}" placeholder="Ingrese el salario" required>
          </div>

          <hr>

          <!-- ISSS -->
          <div class="mb-3">
            <label class="form-label fw-semibold">ISSS (3%):</label>
            <input type="text" class="form-control" name="isss_up" id="isss_up" value="{{$empleado->isss}}" readonly>
          </div>

          <!-- AFP -->
          <div class="mb-3">
            <label class="form-label fw-semibold">AFP (7.25%):</label>
            <input type="text" class="form-control" name="afp_up" id="afp_up" value="{{$empleado->afp}}" readonly>
          </div>

          <!-- Renta -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Renta (10%):</label>
            <input type="text" class="form-control" name="renta_up" id="renta_up" value="{{$empleado->renta}}" readonly>
          </div>

          <!-- Salario Neto -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Salario Neto ($):</label>
            <input type="text" class="form-control" name="salario_neto_up" id="salario_neto_up" value="{{$empleado->salario_neto}}" readonly>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Ventana Modal para Eliminar Empleado-->
<div class="modal fade" id="delete{{$empleado->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content shadow-lg border-0 rounded-3">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="exampleModalLabel">Eliminar Empleado</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <form action="{{route('home.destroy',$empleado->id)}}" method="post" enctype="multipart/form-data">
        @csrf
        @method('DELETE')
        <div class="modal-body">
          <p class="mb-0">¿Estás seguro de eliminar a <strong>{{$empleado->nombre}}</strong>?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-primary">Confirmar</button>
        </div>
      </form>
    </div>
  </div>
</div>
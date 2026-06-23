
<!-- Modal: Crear Empleado -->
<div class="modal fade" id="create" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content shadow-lg border-0 rounded-3">
      <div class="modal-header bg-primary text-white">
        
        <h5 class="modal-title" id="exampleModalLabel">Agregar Empleado</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <form action="{{ route('home.store') }}" method="POST" enctype="multipart/form-data" id="formCreateEmpleado">
        @csrf
        <div class="modal-body">
          <!-- Nombre -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Nombre:</label>
            <input type="text" class="form-control" name="nombre" id="nombre" required>
          </div>

          <!-- Apellido -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Apellido:</label>
            <input type="text" class="form-control" name="apellido" id="apellido" required>
          </div>

          <!-- Salario Devengado -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Salario Devengado ($):</label>
            <input type="number" step="0.01" class="form-control" name="salario_dev" id="salario_dev" placeholder="Ingrese el salario" required>
          </div>

          <hr>

          <!-- ISSS -->
          <div class="mb-3">
            <label class="form-label fw-semibold">ISSS (3%):</label>
            <input type="text" class="form-control" name="isss" id="isss" readonly>
          </div>

          <!-- AFP -->
          <div class="mb-3">
            <label class="form-label fw-semibold">AFP (7.25%):</label>
            <input type="text" class="form-control" name="afp" id="afp" readonly>
          </div>

          <!-- Renta -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Renta (10%):</label>
            <input type="text" class="form-control" name="renta" id="renta" readonly>
          </div>

          <!-- Salario Neto -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Salario Neto ($):</label>
            <input type="text" class="form-control" name="salario_neto" id="salario_neto" readonly>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-warning" id="btnCalcularSalario">Calcular salario</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-primary" id="btnGuardar">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>



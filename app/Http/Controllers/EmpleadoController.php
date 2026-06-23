<?php

namespace App\Http\Controllers;

use App\Models\empleado;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\pdf;
use App\Exports\EmpleadosExport;
use Maatwebsite\Excel\Facades\Excel;

/** Use para el Logout en la pagina home.blade.php**/
use Illuminate\Support\Facades\Auth;


class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //public function index()
  //  {
        //
     //   $empleados=Empleado::all();
	  //  return view('empleado.index', compact('empleados'));
  //  }



    public function index(Request $request)
    {
        //
        $busqueda = trim($request->get('busqueda'));
        $empleados = empleado::where('nombre', 'like', '%' . $busqueda . '%')
            ->orderby('nombre', 'asc')
            ->paginate(2);
        return view('empleado.index', compact('empleados'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }



public function store(Request $request)
{
    // 1. Obteniendo el salario_dev ingresado
    $salario_dev = $request->input('salario_dev');

    // 2. Ejecutando la función de cálculo independiente
    $calculos = $this->calcularSalarioNeto($salario_dev);
    
    // 3. Creando el nuevo empleado y asignar todos los valores
    $empleados = new Empleado;
    $empleados->nombre = $request->input('nombre');
    $empleados->apellido = $request->input('apellido');
    $empleados->salario_dev = $salario_dev;
    
    // Asignando los valores calculados
    $empleados->isss = $calculos['isss'];
    $empleados->afp = $calculos['afp'];
    $empleados->renta = $calculos['renta'];
    $empleados->salario_neto = $calculos['salario_neto'];
    
    $empleados->save();

    return redirect()->back();
}

/**
 * Calcula los descuentos y el salario neto basado en el salario_dev.
 *
 * @param  float|string $salario_dev
 * @return array
 */
private function calcularSalarioNeto($salario_dev): array
{
    // Aseguramos que el valor sea numérico
    $salario_dev = (float) $salario_dev;

    // Constantes de porcentaje
    $porcentaje_isss = 0.03;   // 3%
    $porcentaje_afp = 0.0725; // 7.25%
    $porcentaje_renta = 0.10;  // 10%

    // CÁLCULOS
    $isss = round($salario_dev * $porcentaje_isss, 2);
    $afp = round($salario_dev * $porcentaje_afp, 2);
    $renta = round($salario_dev * $porcentaje_renta, 2);

    // Salario Neto = Salario Dev - (ISSS + AFP + Renta)
    $salario_neto = round($salario_dev - ($isss + $afp + $renta), 2);

    return [
        'isss' => $isss,
        'afp' => $afp,
        'renta' => $renta,
        'salario_neto' => $salario_neto,
    ];
}



    /**
     * Display the specified resource.
     */
    public function show(empleado $empleado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(empleado $empleado)
    {
        //
    }

    public function exportExcel(Request $request) 
    {
    $filtros = $request->only(['mes', 'anio', 'salario_min', 'salario_max', 'departamento']);
    return Excel::download(new EmpleadosExport($filtros), 'Reporte_Planilla_' . now()->format('Ymd_His') . '.xlsx');
    }

public function update(Request $request, $id)
{
    // 1. Buscando el empleado existente
    $empleado = Empleado::findOrFail($id);

    // 2. Obteniendo el nuevo salario devengado
    $salario_dev = (float) $request->input('salario_dev_up');

    // 3. Recalculando los valores con la función ya creada
    $calculos = $this->calcularSalarioNeto($salario_dev);

    // 4. Actualizando los datos del empleado
    $empleado->nombre = $request->input('nombre_up');
    $empleado->apellido = $request->input('apellido_up');
    $empleado->salario_dev = $salario_dev;

    // Asignando los nuevos valores calculados
    $empleado->isss = $calculos['isss'];
    $empleado->afp = $calculos['afp'];
    $empleado->renta = $calculos['renta'];
    $empleado->salario_neto = $calculos['salario_neto'];

    // 5. Guardando cambios
    $empleado->save();

    // 6. Redirigiendo con confirmación
    return redirect()->back()->with('success', 'Empleado actualizado correctamente.');
}

    /**
     * Remove the specified resource from storage.
     */
    //public function destroy(empleado $empleado)
    public function destroy($id)
    {
        //
        $empleados=Empleado::findOrfail($id);
        $empleados->delete();
        return redirect()->back();
    }

    /*public function exportExcel(Request $request) 
    {
    $filtros = $request->only(['mes', 'anio', 'salario_min', 'salario_max', 'departamento']);
    return Excel::download(new EmpleadosExport($filtros), 'Reporte_Planilla_' . now()->format('Ymd_His') . '.xlsx');
    }*/

/** Función agregada para el boton de Logout - Cerrar Sesión - en el archivo home.blade.php 
 * Ubicado en resource\views\home.blade.php**/

    public function logout(Request $request)
    {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
    }

    public function reporte()
    {
        $empleados = Empleado::all();
        $pdf = PDF::loadView('empleado.pdf', compact('empleados'));
        return $pdf->stream();
    }
    
    
}

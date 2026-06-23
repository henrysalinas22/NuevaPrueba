<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadoController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//Rutas agregadas para la clase cliente:
Route::get('/home', [App\Http\Controllers\EmpleadoController::class, 'index'])->name('home');

Route::post('home', [App\Http\Controllers\EmpleadoController::class, 'store'])->name('home.store');

Route::put('home/{empleado}', [App\Http\Controllers\EmpleadoController::class, 'update'])->name('home.update');

Route::delete('home/{empleado}', [App\Http\Controllers\EmpleadoController::class, 'destroy'])->name('home.destroy');

Route::get('/exportar-excel', [App\Http\Controllers\EmpleadoController::class, 'exportExcel'])->name('empleados.excel');

// Grupo de rutas para la gestión de planillas y reportes.
Route::middleware(['auth'])->group(function () {
    
    // Vista principal del Dashboard Estadístico
    Route::get('/dashboard', [EmpleadoController::class, 'dashboard'])->name('empleados.dashboard');

    // Vista contenedora del Reporte Dinámico (Filtros Livewire)
    Route::get('/reportes', function () {
        return view('empleado.reportes_index'); // Creamos esta vista simple a continuación
    })->name('empleados.reportes');

    // Acción de descarga del reporte filtrado a Excel
    Route::get('/empleados/exportar', [EmpleadoController::class, 'exportExcel'])->name('empleados.excel');
    
});
Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



// Ruta reporte PDF

Route::get('empleados/pdf', [App\Http\Controllers\EmpleadoController::class, 'reporte'])->name('empleados.pdf');
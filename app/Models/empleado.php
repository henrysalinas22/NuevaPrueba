<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class empleado extends Model
{
    use HasFactory;
    protected $table='empleados';
    protected $primaryakey='id';
    protected $fillable=['nombre,apellido,salario_dev,isss,afp,renta,salario_neto'];
    protected $guarded=[];
    public $timestamps=false;
}

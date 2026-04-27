<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medico extends Model
{
    //
     use SoftDeletes;
    protected $table="medicos";
    protected $primaryKey = 'id_medico';
    public $timestamps=false;

    protected $fillable=[
    'nombre',
    'apellido_paterno',
    'apellido_materno',
    'id_turno',
    'id_unidad'];

    public function turno(){
        return $this->belongsTo(Turno::class, 'id_turno');
    }
    public function unidad(){
        return $this->belongsTo(Unidad::class, 'id_unidad');
    }


}

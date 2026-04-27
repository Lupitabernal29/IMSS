<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unidad extends Model
{
    //
    use SoftDeletes;
    protected $table="unidades_medicas";
    protected $primaryKey = 'id_unidad';
    public $timestamps=false;

    protected $fillable=[
    'nombre',
    'id_tipo',
    'id_direccion'];
   
    public function direccion() {
    return $this->belongsTo(Direccion::class, 'id_direccion');
    }

    // Relación con el Tipo de Unidad
    public function tipo() {
        return $this->belongsTo(Tipo::class, 'id_tipo');
    }

    
}

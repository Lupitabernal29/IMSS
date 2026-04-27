<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UnidadEspecialidad extends Model
{
    //
    use softDeletes;
    protected $table="unidad_especialidad";
    protected $primaryKey = 'id_uniespecialidad';
    public $timestamps=false;

    protected $fillable=[
    'id_unidad',
    'id_especialidad'];

        public function unidad(){
        return $this->belongsTo(Unidad::class, 'id_unidad');
    }
        public function especialidad(){
        return $this->belongsTo(Especialidad::class, 'id_especialidad');
    }
}

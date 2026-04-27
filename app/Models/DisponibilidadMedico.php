<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DisponibilidadMedico extends Model
{
    //
    use softDeletes;
    protected $table="disponiblidad_medicos";
    protected $primaryKey = 'id_disponibilidad';
    public $timestamps=false;

    protected $fillable=[
    'id_medico',
    'id_dia',
    'id_bloque'];

        public function medico(){
        return $this->belongsTo(Medico::class, 'id_medico');
    }
        public function dia(){
        return $this->belongsTo(Dia::class, 'id_dia');
    }
        public function bloquehorario(){
        return $this->belongsTo(BloqueHorario::class, 'id_bloque');
    }



}

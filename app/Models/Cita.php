<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cita extends Model

{
    use softDeletes;
    //
    protected $table="citas";
    protected $primaryKey = 'id_cita';
    public $timestamps=false;

    protected $fillable=[
    'fecha',
    'id_bloque',
    'id_medico',
    'id_consultorio',
    'id_derechohabiente'];

    //created_at, updated_at, deleted_at (timestamps) pueden llevar valores null
public function bloquehorario(){
        return $this->belongsTo(BloqueHorario::class, 'id_bloque');
    }
public function medico(){
        return $this->belongsTo(Medico::class, 'id_medico');

    }
public function consultorio(){
        return $this->belongsTo(Consultorio::class, 'id_consultorio');
}
    public function derechohabiente(){
        return $this->belongsTo(Derechohabiente::class, 'id_derechohabiente');
    }


}

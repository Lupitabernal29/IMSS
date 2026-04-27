<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicoEspecialidad extends Model
{
    //
    use softDeletes;
    protected $table="medicos_especialidad";
    protected $primaryKey = 'id_medicoes';
    public $timestamps=false;

    protected $fillable=[
    'id_medico',
    'id_especialidad'];


    public function especialidad(){
        return $this->belongsTo(Especialidad::class, 'id_especialidad');
    }

    public function medico(){
        return $this->belongsTo(Medico::class, 'id_medico');
    }


}

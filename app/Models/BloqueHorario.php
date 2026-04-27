<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BloqueHorario extends Model
{
    //
        use softDeletes;
    protected $table="bloques_horario";
    protected $primaryKey = 'id_bloque';
    public $timestamps=false;

    protected $fillable=[
    'hora_inicio',
    'hora_fin',
];
}

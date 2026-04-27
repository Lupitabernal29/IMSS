<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Turno extends Model
{
    //
     use softDeletes;
     protected $table="turnos";
    protected $primaryKey = 'id_turno';
    public $timestamps=false;

    protected $fillable=[
    'turno',
    'hora_inicio',
    'hora_fin'];
}

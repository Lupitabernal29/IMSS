<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Derechohabiente extends Model
{
    //
    use softDeletes;
    protected $table="derechohabientes";
    protected $primaryKey = 'id_derechohabiente';
    public $timestamps=false;

    protected $fillable=[
    'NSS',
    'nombre',
    'apellido_paterno',
    'apellido_materno',
    'sexo',
    'telefono'];
    //created_at, updated_at, deleted_at (timestamps) pueden llevar valores null
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Municipio extends Model
{
    //
     use softDeletes;
    protected $table="municipios";
    protected $primaryKey = 'id_muni';
    public $timestamps=false;

    protected $fillable=[
    'nombre'];
}

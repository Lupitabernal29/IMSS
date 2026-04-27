<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tipo extends Model
{
    //
     use softDeletes;
     protected $table="tipos_uni";
    protected $primaryKey = 'id_tipo';
    public $timestamps=false;

    protected $fillable=[
    'tipo',];

}

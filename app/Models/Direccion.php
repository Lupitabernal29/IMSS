<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Direccion extends Model
{
    //
        use softDeletes;
    protected $table="direcciones";
    protected $primaryKey = 'id_direccion';
    public $timestamps=false;

    protected $fillable=[
    'calle',
    'numero',
    'id_muni'];

    public function municipio(){
        return $this->belongsTo(Municipio::class, 'id_muni');
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Consulta extends Model
{
    //
    use SoftDeletes;
    protected $table="consultas";
    protected $primaryKey = 'id_consulta';
    public $timestamps=false;

    protected $fillable=[
    'id_cita',
    'diagnostico',
    'tratamiento',
    ];
    //created_at, updated_at, deleted_at (timestamps) pueden llevar valores null
   
    public function cita(){
        return $this->belongsTo(Cita::class, 'id_cita');
    }
}

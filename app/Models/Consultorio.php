<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Consultorio extends Model

{
    //
    use softDeletes;
    protected $table="consultorios";
    protected $primaryKey = 'id_consultorio';
    public $timestamps=false;

    protected $fillable=[
    'numero',
    'id_unidad',
    'id_especialidad'];
    //created_at, updated_at, deleted_at (timestamps) pueden llevar valores null

    public function unidad(){
        return $this->belongsTo(Unidad::class, 'id_unidad');
    }
    public function especialidad(){
        return $this->belongsTo(Especialidad::class, 'id_especialidad');
    }
    
}

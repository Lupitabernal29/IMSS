<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Especialidad extends Model
{
     use softDeletes;
    protected $table="especialidades";
    protected $primaryKey = 'id_especialidad';
    public $timestamps=false;

    protected $fillable=[
    'especialidad'];
    //created_at, updated_at, deleted_at (timestamps) pueden llevar valores null
    
}

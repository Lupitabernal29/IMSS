<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dia extends Model
{
    //
    use softDeletes;
    protected $table="dias";
    protected $primaryKey = 'id_dia';
    public $timestamps=false;

    protected $fillable=[
    'dia'];
}

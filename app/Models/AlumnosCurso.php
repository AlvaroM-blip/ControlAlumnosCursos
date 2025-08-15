<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumnosCurso extends Model
{
    protected $table = 'AlumnosCurso';
    protected $primaryKey = 'CI';
    public $timestamps = false;

    protected $fillable = [
        'CI',
        'NOMBRE_ALUMNO',
        'NOMBRE_CURSO',
        'CODIGO_CURSO',
        'SIGLA',
        'FECHA',
        'REGIONAL',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'evento_id',
        'nombre',
        'edad',
        'genero',
        'modalidad',
        'subdivision',
    ];

    public function evento()
    {
        return $this->belongsTo(Evento::class);
    }
    public function inscripciones()
{
    return $this->hasMany(Inscripcion::class);
}

}

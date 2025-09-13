<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    use HasFactory;

    protected $fillable = [
    'nombre',
    'descripcion',
    'fecha_inicio',
    'fecha_fin',
];



public function categorias()
{
    return $this->hasMany(Categoria::class);
}
public function inscripciones()
{
    return $this->hasMany(Inscripcion::class);
}




}

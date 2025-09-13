<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organizacion extends Model
{
    use HasFactory;

    // Laravel espera "organizacions" por defecto. Forzamos el nombre correcto:
    protected $table = 'organizaciones';
    protected $fillable = [
        'user_id',
        'nombre',
        // Agrega otros campos que uses
    ];
    public function user()
{
    return $this->belongsTo(User::class);
}
public function atletas()
{
    return $this->hasMany(Atleta::class);
}


}

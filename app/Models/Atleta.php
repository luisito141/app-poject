<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atleta extends Model
{
    protected $fillable = [
        'codigo',
        'nombre',
        'apellido',
        'fecha_nacimiento',
        'genero',
        'documento',
        'organizacion_id', // en lugar de user_id
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($atleta) {
            $lastId = self::max('id') + 1;
            $atleta->codigo = 'ATL' . str_pad($lastId, 4, '0', STR_PAD_LEFT);
        });
    }



   public function organizacion()
{
    return $this->belongsTo(User::class, 'organizacion_id');
}




    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }

    public function atletas()
{
    return $this->hasMany(Atleta::class, 'organizacion_id');
}

  // 🔹 Mutator para nombre (ej: "juan perez" -> "Juan Perez")
    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = ucwords(strtolower($value));
    }

    // 🔹 Mutator para apellido
    public function setApellidoAttribute($value)
    {
        $this->attributes['apellido'] = ucwords(strtolower($value));
    }


}

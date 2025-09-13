<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    protected $fillable = ['user_id', 'atleta_id', 'evento_id', 'categoria_id'];

    public function organizacion()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function atleta()
    {
        return $this->belongsTo(Atleta::class);
    }

    public function evento()
    {
        return $this->belongsTo(Evento::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}

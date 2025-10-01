<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'cliente';

    protected $fillable = [
        'nombre', 'telefono', 'email'
    ];

    // aclaramos la relacion un cliente puede tener varios equipos
    public function equipos()
    {
        return $this->hasMany(Equipo::class, 'cliente_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tecnico extends Model
{
    use HasFactory;

    protected $table = 'tecnico';

    protected $fillable = [
        'nombre',
        'especialidad',
        'telefono',
        'email'
    ];

    // un tecnico puede tener varios servicios
    public function servicios()
    {
        return $this->hasMany(Servicio::class, 'tecnico_id');
    }
}

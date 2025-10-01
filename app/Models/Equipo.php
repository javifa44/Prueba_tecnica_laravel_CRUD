<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Equipo extends Model
{
    use HasFactory;

    protected $table = 'equipo';

    protected $fillable = [
        'cliente_id',
        'marca_id',
        'tipo',
        'modelo',
        'fecha_ingreso'
    ];
//aclaramos la relacion un equipo puede tener un cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
//relacion un equipo puede tener una marca
    public function marca()
    {
        return $this->belongsTo(Marca::class, 'marca_id');
    }
    //aclaramos que un equipo puede tener varios servicios

    public function servicios()
    {
        return $this->hasMany(Servicio::class, 'equipo_id');
    }
}

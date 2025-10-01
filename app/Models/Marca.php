<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Marca extends Model
{
    use HasFactory;

    protected $table = 'marca';

    protected $fillable = ['nombre'];

    // una marca puede tener varios equipos en el sistema
    public function equipos()
    {
        return $this->hasMany(Equipo::class, 'marca_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $table = "libros";
    protected $primaryKey = "libro_id";
    public $timestamp = true;

    protected $fillable = [
        'titulo','autor','isbn', 'editorial',
        'cantidad_ejemplares','estado', 'imagen_url',
        'anio publicacion', 'ejemplares_disponibles'
    ]
;

public function prestamos(){
    return $this->hasMany(Prestamo::class, 'libro_id', 'libro_id');
}
}

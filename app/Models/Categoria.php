<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    // Esto es lo que faltaba: Permite que los campos 'nombre' y 'slug'
    // sean rellenados automáticamente desde tu petición en Postman.
    protected $fillable = ['nombre', 'slug'];
}
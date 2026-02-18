<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ModelLibro extends Model
{
    protected $table = 'libros';
    protected $primaryKey = 'cod_libro';
    protected $fillable = ['titulo', 'autor', 'descripcion', 'anio', 'genero', 'cod_autor'];    
    public function autor()
    {
        return $this->belongsTo(ModelAutor::class, 'cod_autor', 'id');
    }
}
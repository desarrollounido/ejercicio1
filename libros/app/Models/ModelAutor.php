<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ModelAutor extends Model
{
    protected $table = 'autores';
    protected $primaryKey = 'id';
    protected $fillable = ['nombre', 'apellido', 'cod_libro'];
    
    public function libros()
    {   
        return $this->hasMany(ModelLibro::class, 'cod_autor', 'id');
    }
}
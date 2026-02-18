<?php

namespace App\Repositories\Eloquent;

use App\Http\Requests\LibroData;
use App\Models\ModelLibro;
use App\Repositories\Interfaces\LibroInterface;

class LibroRepository implements LibroInterface
{
    public function getAllLibros(): array
    {
        return ModelLibro::all()->toArray();

        //SELECT * FROM LIBROS;
    }

    public function getLibroById(int $id): ?array
    {
        $libro = ModelLibro::find($id);

        //SELECT * FROM LIBROS WHERE ID = $id;
        return $libro ? $libro->toArray() : null;


    }

    public function createLibro(array $data): array
    {
        $libro = ModelLibro::create($data);

        //INSERT INTO LIBROS (title, author, published_date) VALUES ($data['title'], $data['author'], $data['published_date']);
        return $libro->toArray();
    }

    public function updateLibro(int $id, array $data): ?array
    {
        $libro = ModelLibro::find($id);

        //UPDATE LIBROS SET title = $data['title'], author = $data['author'], published_date = $data['published_date'] WHERE ID = $id;
        if (!$libro) {
            return null;
        }
        $libro->update($data);
        return $libro->toArray();
    }

    public function deleteLibro(int $id): bool
    {
        $libro = ModelLibro::find($id);

        //DELETE FROM LIBROS WHERE ID = $id;
        if (!$libro) {
            return false;
        }
        return (bool) $libro->delete();
    }
}
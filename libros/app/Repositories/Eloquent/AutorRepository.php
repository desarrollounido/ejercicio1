<?php

namespace App\Repositories\Eloquent;

use App\Http\Requests\AutorRequest;
use App\Models\ModelAutor;
use App\Repositories\Interfaces\AutorInterface;

class AutorRepository implements AutorInterface
{
    public function getAllAutores(): array
    {
        return ModelAutor::all()->toArray();
    }

    public function getAutorById(int $id): ?array
    {
        $autor = ModelAutor::find($id);
        return $autor ? $autor->toArray() : null;
    }

    public function createAutor(array $data): array
    {
        $autor = ModelAutor::create($data);
        return $autor->toArray();
    }

    public function updateAutor(int $id, array $data): ?array
    {
        $autor = ModelAutor::find($id);
        if (!$autor) {
            return null;
        }
        $autor->update($data);
        return $autor->toArray();
    }

    public function deleteAutor(int $id): bool
    {
        $autor = ModelAutor::find($id);
        if (!$autor) {
            return false;
        }
        return (bool) $autor->delete();
    }
}
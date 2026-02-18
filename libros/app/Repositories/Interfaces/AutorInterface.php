<?php

namespace App\Repositories\Interfaces;

interface AutorInterface
{
    public function getAllAutores(): array;

    public function getAutorById(int $id): ?array;

    public function createAutor(array $data): array;

    public function updateAutor(int $id, array $data): ?array;

    public function deleteAutor(int $id): bool;
}
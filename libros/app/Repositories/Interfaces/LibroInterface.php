<?php 

namespace App\Repositories\Interfaces;

interface LibroInterface
{
    public function getAllLibros(): array;

    public function getLibroById(int $id): ?array;

    public function createLibro(array $data): array;

    public function updateLibro(int $id, array $data): ?array;

    public function deleteLibro(int $id): bool;
}
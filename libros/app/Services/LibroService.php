<?php 

namespace App\Services;

use App\Repositories\Interfaces\LibroInterface;

class LibroService
{
    protected LibroInterface $libroRepository;
    
    public function __construct(LibroInterface $libroRepository)
    {
        $this->libroRepository = $libroRepository;
    }

    public function getAllLibros(): array
    {
        return $this->libroRepository->getAllLibros();
    }

    public function getLibroById(int $id): ?array
    {
        return $this->libroRepository->getLibroById($id);
    }

    public function createLibro(array $data): array
    {
        return $this->libroRepository->createLibro($data);
    }

    public function updateLibro(int $id, array $data): ?array
    {
        return $this->libroRepository->updateLibro($id, $data);
    }

    public function deleteLibro(int $id): bool
    {
        return $this->libroRepository->deleteLibro($id);
    }
}
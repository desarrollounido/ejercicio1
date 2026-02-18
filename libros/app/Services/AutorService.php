<?php

namespace App\Services;

use App\Repositories\Interfaces\AutorInterface;
class AutorService
{
    protected $autorRepository;

    public function __construct(AutorInterface $autorRepository)
    {
        $this->autorRepository = $autorRepository;
    }

    public function getAllAutores(): array
    {
        return $this->autorRepository->getAllAutores();
    }

    public function getAutorById(int $id): ?array
    {
        return $this->autorRepository->getAutorById($id);
    }

    public function createAutor(array $data): array
    {
        return $this->autorRepository->createAutor($data);
    }

    public function updateAutor(int $id, array $data): ?array
    {
        return $this->autorRepository->updateAutor($id, $data);
    }

    public function deleteAutor(int $id): bool
    {
        return $this->autorRepository->deleteAutor($id);
    }
}
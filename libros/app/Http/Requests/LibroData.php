<?php

namespace App\Http\Requests;

/**
 * Simple value object for a Libro validated payload.
 * Improves static analysis and editor autocompletion.
 */
final class LibroData
{
    public function __construct(
        public string $titulo,
        public string $autor,
        public string $isbn,
        public int $anio_publicacion,
    ) {}

    public static function fromRequest(LibroRequest $request): self
    {
        $v = $request->validated();

        return new self(
            (string) ($v['titulo'] ?? ''),
            (string) ($v['autor'] ?? ''),
            (string) ($v['isbn'] ?? ''),
            (int) ($v['anio_publicacion'] ?? 0),
        );
    }

    /**
     * Return array representation (useful for model creation).
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'titulo' => $this->titulo,
            'autor' => $this->autor,
            'isbn' => $this->isbn,
            'anio_publicacion' => $this->anio_publicacion,
        ];
    }
}

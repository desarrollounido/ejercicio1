<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LibroRequest;
use App\Services\LibroService;

class LibroController extends Controller
{
    public LibroService $libroService;

    public function __construct(LibroService $libroService)
    {
        $this->libroService = $libroService;
    }

    public function index()
    {
        $libros = $this->libroService->getAllLibros();
        return response()->json([
            'message' => 'Libros retrieved successfully',
            'data' => $libros
        ], 200);
    }

    public function show($id)
    {
        $libro = $this->libroService->getLibroById($id);
        if (!$libro) {
            return response()->json([
                'message' => 'Libro not found'
            ], 404);
        }
        return response()->json([
            'message' => 'Libro retrieved successfully',
            'data' => $libro
        ], 200);
    }

    public function store(LibroRequest $request)
    {
        $data = $request->validated();
        $libro = $this->libroService->createLibro($data);
        return response()->json([
            'message' => 'Libro created successfully',
            'data' => $libro
        ], 201);
    }

    public function update(LibroRequest $request, $id)
    {
        $data = $request->validated();
        $libro = $this->libroService->updateLibro($id, $data);
        if (!$libro) {
            return response()->json([
                'message' => 'Libro not found'
            ], 404);
        }
        return response()->json([
            'message' => 'Libro updated successfully',
            'data' => $libro
        ], 200);
    }

    public function destroy($id)
    {
        $deleted = $this->libroService->deleteLibro($id);
        if (!$deleted) {
            return response()->json([
                'message' => 'Libro not found'
            ], 404);
        }
        return response()->json([
            'message' => 'Libro deleted successfully'
        ], 200);
    }
}

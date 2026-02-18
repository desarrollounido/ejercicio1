<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AutorService;

class AutorController extends Controller
{
    protected $autorService;

    public function __construct(AutorService $autorService)
    {
        $this->autorService = $autorService;
    }

    public function index()
    {
        $data = $this->autorService->getAllAutores();
        return response()->json([
            'message' => 'Autores retrieved successfully',
            'data' => $data
            
        ], 200);


    }

    public function show($id)
    {
        $data = $this->autorService->getAutorById($id);
        if ($data) {
            return response()->json([
                'message' => 'Autor retrieved successfully',
                'data' => $data
            ], 200);
        } else {
            return response()->json([
                'message' => 'Autor not found'
            ], 404);
        }
    }

    public function store(Request $request)
    {
        $data = $this->autorService->createAutor($request->all());
        return response()->json([
            'message' => 'Autor created successfully',
            'data' => $data
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $data = $this->autorService->updateAutor($id, $request->all());
        if ($data) {
            return response()->json([
                'message' => 'Autor updated successfully',
                'data' => $data
            ], 200);
        } else {
            return response()->json([
                'message' => 'Autor not found'
            ], 404);
        }
    }

    public function destroy($id)
    {
        $deleted = $this->autorService->deleteAutor($id);
        if ($deleted) {
            return response()->json([
                'message' => 'Autor deleted successfully'
            ], 200);
        } else {
            return response()->json([
                'message' => 'Autor not found'
            ], 404);
        }
    }

    
    
}

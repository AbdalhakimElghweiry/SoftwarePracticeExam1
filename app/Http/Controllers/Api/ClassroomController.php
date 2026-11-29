<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Classroom::withCount('students')->get()]);
    }

    public function show(Classroom $classroom): JsonResponse
    {
        return response()->json(['data' => $classroom->load('students')]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'discription' => ['required', 'string'],
        ]);

        return response()->json(['data' => Classroom::create($data)], 201);
    }
}

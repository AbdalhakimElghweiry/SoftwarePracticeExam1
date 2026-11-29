<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\JsonResponse;

class StudentController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Student::with('classroom')->get()]);
    }

    public function show(Student $student): JsonResponse
    {
        return response()->json(['data' => $student->load(['classroom', 'courses'])]);
    }

    public function destroy(Student $student): JsonResponse
    {
        if ($student->enrollments()->exists()) {
            return response()->json(['message' => 'Students with course enrollments cannot be deleted.'], 409);
        }

        $student->delete();

        return response()->json(null, 204);
    }
}

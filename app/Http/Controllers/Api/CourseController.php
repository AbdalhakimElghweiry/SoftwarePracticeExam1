<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Course::with('teacher')->get()]);
    }

    public function show(Course $course): JsonResponse
    {
        return response()->json(['data' => $course->load(['teacher', 'students'])]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'unique:courses,code'],
            'diescription' => ['required', 'string'],
            'teacher_id' => ['required', 'integer', 'exists:teachers,id'],
        ]);

        return response()->json(['data' => Course::create($data)->load('teacher')], 201);
    }

    public function update(Request $request, Course $course): JsonResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => ['sometimes', 'required', 'string', 'max:255', 'unique:courses,code,'.$course->id],
            'diescription' => ['sometimes', 'required', 'string'],
            'teacher_id' => ['sometimes', 'required', 'integer', 'exists:teachers,id'],
        ]);

        $course->update($data);

        return response()->json(['data' => $course->load('teacher')]);
    }

    public function destroy(Course $course): JsonResponse
    {
        if ($course->enrollments()->exists()) {
            return response()->json(['message' => 'Courses with student enrollments cannot be deleted.'], 409);
        }

        $course->delete();

        return response()->json(null, 204);
    }
}

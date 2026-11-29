<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function enroll(Request $request): JsonResponse
    {
        $data = $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        /** @var Student $student */
        $student = $request->user();

        if ($student->enrollments()->where('course_id', $data['course_id'])->exists()) {
            return response()->json(['message' => 'The student is already enrolled in this course.'], 409);
        }

        $enrollment = Enrollment::create([
            ...$data,
            'student_id' => $student->id,
        ]);

        return response()->json(['data' => $enrollment->load(['student', 'course'])], 201);
    }

    public function myEnrollments(Request $request): JsonResponse
    {
        /** @var Student $student */
        $student = $request->user();

        return response()->json([
            'data' => $student->enrollments()->with('course')->get(),
        ]);
    }

    public function cancel(Request $request, Enrollment $enrollment): JsonResponse
    {
        /** @var Student $student */
        $student = $request->user();

        if ($enrollment->student_id !== $student->id) {
            return response()->json(['message' => 'Enrollment not found.'], 404);
        }

        $enrollment->delete();

        return response()->json(null, 204);
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Enrollment::with(['student', 'course'])->get(),
        ]);
    }

    public function complete(Enrollment $enrollment): JsonResponse
    {
        $enrollment->update(['is_completed' => true]);

        return response()->json(['data' => $enrollment->load(['student', 'course'])]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentAuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'student_number' => ['required', 'string', 'max:255', 'unique:students,student_number'],
            'password' => ['required', 'string', 'min:8'],
            'classroom_id' => ['required', 'integer', 'exists:classrooms,id'],
        ]);

        $student = Student::create($data);

        return response()->json([
            'token' => $student->createToken('student')->plainTextToken,
            'student' => $student->load('classroom'),
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $student = Student::where('email', $credentials['email'])->first();

        if (! $student || ! Hash::check($credentials['password'], $student->password)) {
            return response()->json(['message' => 'The provided credentials are incorrect.'], 401);
        }

        return response()->json([
            'token' => $student->createToken('student')->plainTextToken,
            'student' => $student->load('classroom'),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['student' => $request->user()->load('classroom')]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully.']);
    }
}

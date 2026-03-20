<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TeacherController extends Controller
{
    public function index()
    {
        try {
            $teachers = Teacher::with(['user', 'role', 'image', 'education', 'experience'])->get();
            return $this->successResponse($teachers);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id|unique:teachers',
                'teacher_role_id' => 'required|exists:teacher_roles,id',
                'name' => 'required|string|max:255',
                'gender' => 'required|in:male,female',
                'phone' => 'required|string|max:20',
                'email' => 'required|email|unique:teachers',
                'dob' => 'required|date',
                'position' => 'required|string|max:255',
                'about' => 'nullable|string',
                'image_id' => 'nullable|exists:images,id',
                'is_active' => 'boolean',
            ]);

            $teacher = Teacher::create($validated);
            $teacher->load(['user', 'role', 'image']);
            return $this->successResponse($teacher, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(Teacher $teacher)
    {
        try {
            $teacher->load(['user', 'role', 'image', 'education', 'experience', 'contents', 'blogs']);
            return $this->successResponse($teacher);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, Teacher $teacher)
    {
        try {
            $validated = $request->validate([
                'teacher_role_id' => 'sometimes|required|exists:teacher_roles,id',
                'name' => 'sometimes|required|string|max:255',
                'gender' => 'sometimes|required|in:male,female',
                'phone' => 'sometimes|required|string|max:20',
                'email' => 'sometimes|required|email|unique:teachers,email,' . $teacher->id,
                'dob' => 'sometimes|required|date',
                'position' => 'sometimes|required|string|max:255',
                'about' => 'nullable|string',
                'image_id' => 'nullable|exists:images,id',
                'is_active' => 'boolean',
            ]);

            $teacher->update($validated);
            $teacher->load(['user', 'role', 'image']);
            return $this->successResponse($teacher, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(Teacher $teacher)
    {
        try {
            $teacher->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

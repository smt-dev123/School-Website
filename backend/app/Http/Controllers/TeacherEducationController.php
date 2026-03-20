<?php

namespace App\Http\Controllers;

use App\Models\TeacherEducation;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TeacherEducationController extends Controller
{
    public function index()
    {
        try {
            $teacherEducation = TeacherEducation::all();
            return $this->successResponse($teacherEducation);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                // Add validation rules here
            ]);

            $teacherEducation = TeacherEducation::create($validated);
            return $this->successResponse($teacherEducation, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(TeacherEducation $teacherEducation)
    {
        try {
            return $this->successResponse($teacherEducation);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, TeacherEducation $teacherEducation)
    {
        try {
            $validated = $request->validate([
                // Add validation rules here
            ]);

            $teacherEducation->update($validated);
            return $this->successResponse($teacherEducation, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(TeacherEducation $teacherEducation)
    {
        try {
            $teacherEducation->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

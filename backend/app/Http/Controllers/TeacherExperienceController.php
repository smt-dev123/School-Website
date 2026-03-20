<?php

namespace App\Http\Controllers;

use App\Models\TeacherExperience;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TeacherExperienceController extends Controller
{
    public function index()
    {
        try {
            $teacherExperience = TeacherExperience::all();
            return $this->successResponse($teacherExperience);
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

            $teacherExperience = TeacherExperience::create($validated);
            return $this->successResponse($teacherExperience, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(TeacherExperience $teacherExperience)
    {
        try {
            return $this->successResponse($teacherExperience);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, TeacherExperience $teacherExperience)
    {
        try {
            $validated = $request->validate([
                // Add validation rules here
            ]);

            $teacherExperience->update($validated);
            return $this->successResponse($teacherExperience, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(TeacherExperience $teacherExperience)
    {
        try {
            $teacherExperience->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

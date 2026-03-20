<?php

namespace App\Http\Controllers;

use App\Models\TeacherRole;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TeacherRoleController extends Controller
{
    public function index()
    {
        try {
            $teacherRole = TeacherRole::all();
            return $this->successResponse($teacherRole);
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

            $teacherRole = TeacherRole::create($validated);
            return $this->successResponse($teacherRole, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(TeacherRole $teacherRole)
    {
        try {
            return $this->successResponse($teacherRole);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, TeacherRole $teacherRole)
    {
        try {
            $validated = $request->validate([
                // Add validation rules here
            ]);

            $teacherRole->update($validated);
            return $this->successResponse($teacherRole, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(TeacherRole $teacherRole)
    {
        try {
            $teacherRole->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

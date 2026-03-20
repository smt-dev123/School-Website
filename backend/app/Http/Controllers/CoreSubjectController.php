<?php

namespace App\Http\Controllers;

use App\Models\CoreSubject;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CoreSubjectController extends Controller
{
    public function index()
    {
        try {
            $coreSubject = CoreSubject::all();
            return $this->successResponse($coreSubject);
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

            $coreSubject = CoreSubject::create($validated);
            return $this->successResponse($coreSubject, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(CoreSubject $coreSubject)
    {
        try {
            return $this->successResponse($coreSubject);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, CoreSubject $coreSubject)
    {
        try {
            $validated = $request->validate([
                // Add validation rules here
            ]);

            $coreSubject->update($validated);
            return $this->successResponse($coreSubject, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(CoreSubject $coreSubject)
    {
        try {
            $coreSubject->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

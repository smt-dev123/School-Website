<?php

namespace App\Http\Controllers;

use App\Models\AdditionalSubject;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AdditionalSubjectController extends Controller
{
    public function index()
    {
        try {
            $subjects = AdditionalSubject::with('coreList')->get();
            return $this->successResponse($subjects);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'core_list_id' => 'required|exists:core_lists,id',
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'is_active' => 'boolean',
            ]);

            $subject = AdditionalSubject::create($validated);
            $subject->load('coreList');
            return $this->successResponse($subject, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(AdditionalSubject $additionalSubject)
    {
        try {
            $additionalSubject->load('coreList');
            return $this->successResponse($additionalSubject);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, AdditionalSubject $additionalSubject)
    {
        try {
            $validated = $request->validate([
                'core_list_id' => 'sometimes|required|exists:core_lists,id',
                'name' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string',
                'is_active' => 'boolean',
            ]);

            $additionalSubject->update($validated);
            $additionalSubject->load('coreList');
            return $this->successResponse($additionalSubject, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(AdditionalSubject $additionalSubject)
    {
        try {
            $additionalSubject->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

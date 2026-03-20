<?php

namespace App\Http\Controllers;

use App\Models\ClubType;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ClubTypeController extends Controller
{
    public function index()
    {
        try {
            $clubType = ClubType::all();
            return $this->successResponse($clubType);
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

            $clubType = ClubType::create($validated);
            return $this->successResponse($clubType, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(ClubType $clubType)
    {
        try {
            return $this->successResponse($clubType);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, ClubType $clubType)
    {
        try {
            $validated = $request->validate([
                // Add validation rules here
            ]);

            $clubType->update($validated);
            return $this->successResponse($clubType, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(ClubType $clubType)
    {
        try {
            $clubType->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\OurCore;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class OurCoreController extends Controller
{
    public function index()
    {
        try {
            $ourCore = OurCore::all();
            return $this->successResponse($ourCore);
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

            $ourCore = OurCore::create($validated);
            return $this->successResponse($ourCore, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(OurCore $ourCore)
    {
        try {
            return $this->successResponse($ourCore);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, OurCore $ourCore)
    {
        try {
            $validated = $request->validate([
                // Add validation rules here
            ]);

            $ourCore->update($validated);
            return $this->successResponse($ourCore, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(OurCore $ourCore)
    {
        try {
            $ourCore->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

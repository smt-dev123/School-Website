<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PartnerController extends Controller
{
    public function index()
    {
        try {
            $partner = Partner::with('image')->get();
            return $this->successResponse($partner);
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

            $partner = Partner::create($validated);
            return $this->successResponse($partner, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(Partner $partner)
    {
        try {
            return $this->successResponse($partner);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, Partner $partner)
    {
        try {
            $validated = $request->validate([
                // Add validation rules here
            ]);

            $partner->update($validated);
            return $this->successResponse($partner, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(Partner $partner)
    {
        try {
            $partner->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

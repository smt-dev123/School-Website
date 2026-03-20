<?php

namespace App\Http\Controllers;

use App\Models\LatestNew;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LatestNewController extends Controller
{
    public function index()
    {
        try {
            $latestNew = LatestNew::all();
            return $this->successResponse($latestNew);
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

            $latestNew = LatestNew::create($validated);
            return $this->successResponse($latestNew, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(LatestNew $latestNew)
    {
        try {
            return $this->successResponse($latestNew);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, LatestNew $latestNew)
    {
        try {
            $validated = $request->validate([
                // Add validation rules here
            ]);

            $latestNew->update($validated);
            return $this->successResponse($latestNew, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(LatestNew $latestNew)
    {
        try {
            $latestNew->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\LatestNewTag;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LatestNewTagController extends Controller
{
    public function index()
    {
        try {
            $latestNewTag = LatestNewTag::all();
            return $this->successResponse($latestNewTag);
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

            $latestNewTag = LatestNewTag::create($validated);
            return $this->successResponse($latestNewTag, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(LatestNewTag $latestNewTag)
    {
        try {
            return $this->successResponse($latestNewTag);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, LatestNewTag $latestNewTag)
    {
        try {
            $validated = $request->validate([
                // Add validation rules here
            ]);

            $latestNewTag->update($validated);
            return $this->successResponse($latestNewTag, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(LatestNewTag $latestNewTag)
    {
        try {
            $latestNewTag->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Header;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class HeaderController extends Controller
{
    public function index()
    {
        try {
            $header = Header::all();
            return $this->successResponse($header);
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

            $header = Header::create($validated);
            return $this->successResponse($header, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(Header $header)
    {
        try {
            return $this->successResponse($header);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, Header $header)
    {
        try {
            $validated = $request->validate([
                // Add validation rules here
            ]);

            $header->update($validated);
            return $this->successResponse($header, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(Header $header)
    {
        try {
            $header->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

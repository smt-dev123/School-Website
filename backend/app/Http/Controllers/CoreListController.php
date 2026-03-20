<?php

namespace App\Http\Controllers;

use App\Models\CoreList;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CoreListController extends Controller
{
    public function index()
    {
        try {
            $coreList = CoreList::all();
            return $this->successResponse($coreList);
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

            $coreList = CoreList::create($validated);
            return $this->successResponse($coreList, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(CoreList $coreList)
    {
        try {
            return $this->successResponse($coreList);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, CoreList $coreList)
    {
        try {
            $validated = $request->validate([
                // Add validation rules here
            ]);

            $coreList->update($validated);
            return $this->successResponse($coreList, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(CoreList $coreList)
    {
        try {
            $coreList->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

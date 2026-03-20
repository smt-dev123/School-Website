<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BlogController extends Controller
{
    public function index()
    {
        try {
            $blog = Blog::with('image', 'tag')->get();
            return $this->successResponse($blog);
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

            $blog = Blog::create($validated);
            return $this->successResponse($blog, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(Blog $blog)
    {
        try {
            $blog->load([
                'teacher' => function ($query) {
                    $query->select('id', 'name', 'image_id', 'position')->with('image');
                },
                'image',
                'tag'
            ]);
            return $this->successResponse($blog);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, Blog $blog)
    {
        try {
            $validated = $request->validate([
                // Add validation rules here
            ]);

            $blog->update($validated);
            return $this->successResponse($blog, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(Blog $blog)
    {
        try {
            $blog->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

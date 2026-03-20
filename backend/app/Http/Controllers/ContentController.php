<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ContentController extends Controller
{
    public function index()
    {
        try {
            $content = Content::with(['teacher', 'type', 'image'])->get();
            return $this->successResponse($content);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'teacher_id' => 'required|exists:teachers,id',
                'content_type_id' => 'required|exists:content_types,id',
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'image_id' => 'nullable|exists:images,id',
                'slug' => 'nullable|string|unique:contents',
                'is_active' => 'boolean',
            ]);

            $content = Content::create($validated);
            $content->load(['teacher', 'type', 'image']);
            return $this->successResponse($content, 'Created successfully', Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(Content $content)
    {
        try {
            $content->load(['teacher', 'type', 'image']);
            return $this->successResponse($content);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request, Content $content)
    {
        try {
            $validated = $request->validate([
                'teacher_id' => 'sometimes|required|exists:teachers,id',
                'content_type_id' => 'sometimes|required|exists:content_types,id',
                'title' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string',
                'image_id' => 'nullable|exists:images,id',
                'slug' => 'nullable|string|unique:contents,slug,' . $content->id,
                'is_active' => 'boolean',
            ]);

            $content->update($validated);
            $content->load(['teacher', 'type', 'image']);
            return $this->successResponse($content, 'Updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(Content $content)
    {
        try {
            $content->delete();
            return $this->successResponse(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), null, Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

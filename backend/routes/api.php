<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdditionalSubjectController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogTagController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\ClubTypeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactDetailController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\ContentTypeController;
use App\Http\Controllers\CoreListController;
use App\Http\Controllers\CoreSubjectController;
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\HeaderController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\LatestNewController;
use App\Http\Controllers\LatestNewTagController;
use App\Http\Controllers\OfficeHourController;
use App\Http\Controllers\OurCoreController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\SlideController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherEducationController;
use App\Http\Controllers\TeacherExperienceController;
use App\Http\Controllers\TeacherRoleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['message' => 'ដំណើរការ​បានជោគជ័យ!'], 200);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('image', ImageController::class);
Route::apiResource('header', HeaderController::class);
Route::prefix('teacher')->group(function () {
    Route::apiResource('', TeacherController::class)->parameters(['' => 'teacher']);
    Route::apiResource('role', TeacherRoleController::class);
    Route::apiResource('education', TeacherEducationController::class);
    Route::apiResource('experience', TeacherExperienceController::class);
    Route::apiResource('office-hour', OfficeHourController::class);
});
Route::prefix('content')->group(function () {
    Route::apiResource('', ContentController::class)->parameters(['' => 'content']);
    Route::apiResource('type', ContentTypeController::class);
});
Route::prefix('blog')->group(function () {
    Route::apiResource('', BlogController::class)->parameters(['' => 'blog']);
    Route::apiResource('blog-tag', BlogTagController::class);
    Route::apiResource('tag', TagController::class);
});
Route::prefix('latest-news')->group(function () {
    Route::apiResource('', LatestNewController::class)->parameters(['' => 'latest-new']);
    Route::apiResource('tag', LatestNewTagController::class);
});
Route::apiResource('slide', SlideController::class);
Route::apiResource('partner', PartnerController::class);
Route::prefix('club')->group(function () {
    Route::apiResource('', ClubController::class)->parameters(['' => 'club']);
    Route::apiResource('type', ClubTypeController::class);
});
Route::apiResource('curriculum', CurriculumController::class);
Route::prefix('core')->group(function () {
    Route::apiResource('', CoreListController::class)->parameters(['' => 'core-list']);
    Route::apiResource('subject', CoreSubjectController::class);
    Route::apiResource('additional-subject', AdditionalSubjectController::class);
    Route::apiResource('our-core', OurCoreController::class);
});
Route::prefix('contact')->group(function () {
    Route::apiResource('', ContactController::class)->parameters(['' => 'contact']);
    Route::apiResource('detail', ContactDetailController::class);
});
Route::apiResource('about', AboutController::class);

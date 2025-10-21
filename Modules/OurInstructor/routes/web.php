<?php

use Illuminate\Support\Facades\Route;
use Modules\OurInstructor\app\Http\Controllers\OurInstructorController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['as' => 'admin.', 'prefix' => 'admin', 'middleware' => ['auth:admin', 'translation']], function () {
    Route::get('instructor-list', [OurInstructorController::class, 'index']);
    Route::get('instructor-list/{id}', [OurInstructorController::class, 'edit']);

    Route::post('instructor-list/{id}', [OurInstructorController::class, 'update']);

    Route::get('add-new-instructor', [OurInstructorController::class, 'create']);
    Route::post('add-new-instructor', [OurInstructorController::class, 'store']);
    Route::delete('instructor/{id}', [OurInstructorController::class, 'destroy']);

});
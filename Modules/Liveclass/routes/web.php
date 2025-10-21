<?php

use App\Http\Controllers\BigBlueButtonController;
use Illuminate\Support\Facades\Route;
use Modules\Liveclass\app\Http\Controllers\LiveclassController;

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



Route::group(['as' => 'admin.', 'prefix' => 'admin', 'middleware' => ['translation']], function () {
Route::get('liveclass', [LiveclassController::class,'index']);    
Route::get('/meetings', [BigBlueButtonController::class, 'listMeetings']);
Route::get('/recordings', [BigBlueButtonController::class, 'recordings']);

Route::post('liveclass/delete/{id}', [BigBlueButtonController::class, 'delete']);

// Route::get('/create-meeting', [BigBlueButtonController::class, 'createMeeting_admin']);
Route::post('create-meeting/{id}', [BigBlueButtonController::class, 'createMeeting']);
Route::post('end-meeting/{id}', [BigBlueButtonController::class, 'endMetting']);

});
Route::get('/student/join-meeting/{password}/{mettingID}', [BigBlueButtonController::class, 'joinMeeting'])->name('join.meeting');
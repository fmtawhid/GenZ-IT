<?php

use Illuminate\Support\Facades\Route;
use Modules\SocialLink\app\Http\Controllers\SocialLinkController;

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
    Route::resource('social-link', SocialLinkController::class)->names('social-link');
    Route::post('facebook-group', [SocialLinkController::class, 'facebook_group']);
});

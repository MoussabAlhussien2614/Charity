<?php

use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\VolunteerCampaingsController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login', [AuthController::class, 'login']);
Route::post('/volunteering', [AuthController::class, 'register']);
Route::post('/p2pregister', [AuthController::class, 'p2p_register']);


Route::middleware(['auth:sanctum'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/participation/{id}', [VolunteerCampaingsController::class, 'participation']);


});


Route::get('/index_campaing', [VolunteerCampaingsController::class, 'index_campaing']);
Route::get('/show_campaing/{id}', [VolunteerCampaingsController::class, 'show_campaing']);



Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    ////////// admin
    Route::get('/active/{id}', [VolunteerController::class, 'active']);
    Route::get('/show_volunteer_active', [VolunteerController::class, 'show_Volunteer_Active']);
    Route::get('/show_volunteer_no_active', [VolunteerController::class, 'show_Volunteer_No_Active']);

// campaings
    Route::post('/store_campaing', [VolunteerCampaingsController::class, 'store_campaing']);
    Route::post('/update_campaing/{id}', [VolunteerCampaingsController::class, 'update_campaing']);
    Route::get('/show_Volunteer_participation/{id}', [VolunteerCampaingsController::class, 'show_Volunteer_participation']);


    Route::post('/showSpecializationFilter', [VolunteerController::class, 'showSpecializationFilter']);
    Route::post('/showSkillsFilter', [VolunteerController::class, 'showSkillsFilter']);
    Route::post('/showAddressFilter', [VolunteerController::class, 'showAddressFilter']);
});

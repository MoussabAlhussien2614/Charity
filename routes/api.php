<?php

use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\ClothingController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ReferOfferController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\VolunteerCampaingsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PDonationController;
use App\Http\Controllers\PDCategoryController;
use App\Http\Controllers\FundraisingsController;
use App\Http\Controllers\ProgramsController;
use App\Http\Controllers\ProgramDonationController;
use App\Http\Controllers\FundraisingDonationController;
use App\Http\Controllers\SupportCategoryController;
use App\Http\Controllers\SupportController;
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


//  program and fundraising donations
Route::post('/program_donation/{id}', [ProgramDonationController::class, 'program_donation']);
Route::post('/fundraising_donation/{id}', [FundraisingDonationController::class, 'fundraising_donation']);




Route::middleware(['auth:sanctum'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
});


// Support
Route::get('/show_S_category/{id}', [SupportCategoryController::class, 'show_S_category']);
Route::get('/index_S_category', [SupportCategoryController::class, 'index_S_category']);
Route::post('/store_support', [SupportController::class, 'store_support']);





//Refer offer
Route::post('/addReferOffer', [ReferOfferController::class, 'addReferOffer']);

// campaigns
Route::get('/index_campaing', [VolunteerCampaingsController::class, 'index_campaing']);
Route::get('/show_campaing/{id}', [VolunteerCampaingsController::class, 'show_campaing']);

// posts
Route::get('/visitorShowAll', [PostController::class , 'visitorShowAll']);

//history
Route::post('/showByYearHistory', [HistoryController::class , 'showByYear']);


// p_donation
    Route::get('/show_P_D_category/{id}', [PDCategoryController::class, 'show_P_D_category']);
    Route::get('/index_P_D_category', [PDCategoryController::class, 'index_P_D_category']);
    Route::post('/store_P_donation', [PDonationController::class, 'store_P_donation']);
// fundraising

    Route::get('/show_fundraising/{id}', [FundraisingsController::class, 'show_fundraising']);
    Route::get('/index_fundraising', [FundraisingsController::class, 'index_fundraising']);
// program
    Route::get('/show_program/{id}', [ProgramsController::class, 'show_program']);
    Route::get('/index_program', [ProgramsController::class, 'index_program']);

// ********** volunteer APIs ***********
Route::middleware(['auth:sanctum', 'volunteer'])->group(function () {

    Route::get('/participation/{id}', [VolunteerCampaingsController::class, 'participation']);
});


// *********** Admin APIs ***********
Route::middleware(['auth:sanctum', 'admin'])->group(function () {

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

// P_Donation_category
    Route::post('/store_P_D_category', [PDCategoryController::class, 'store_P_D_category']);
    Route::post('/update_P_D_category/{id}', [PDCategoryController::class, 'update_P_D_category']);
    Route::post('/delete_P_D_category/{id}', [PDCategoryController::class, 'delete_P_D_category']);


// P_Donation


    Route::post('/store_P_donation_chairty', [PDonationController::class, 'store_P_donation_chairty']);
    Route::get('/show_P_Donation/{id}', [PDonationController::class, 'show_P_Donation']);
    Route::get('/index_P_Donation', [PDonationController::class, 'index_P_Donation']);
    Route::get('/accept/{id}', [PDonationController::class, 'accept']);
    Route::get('/refuse/{id}', [PDonationController::class, 'refuse']);
    Route::get('/show_P_Donations_accept', [PDonationController::class, 'show_P_Donations_accept']);
    Route::get('/show_P_Donations_wait', [PDonationController::class, 'show_P_Donations_wait']);
    Route::get('/show_P_Donations_refuse', [PDonationController::class, 'show_P_Donations_refuse']);
    Route::get('/show_suitable_beneficiaries', [PDonationController::class, 'show_suitable_beneficiaries']);





// Beneficiary
    Route::post('/add_beneficiary',[BeneficiaryController::class, 'addBeneficiary']);
    Route::get('/rateFilter',[BeneficiaryController::class, 'rateFilter']);
    Route::post('/aidSuggestedFilter',[BeneficiaryController::class, 'aidSuggestedFilter']);
    Route::get('/allBeneficiaries',[BeneficiaryController::class, 'allBeneficiaries']);
    Route::get('/oneBeneficiaryDetails/{id}',[BeneficiaryController::class, 'oneBeneficiaryDetails']);
    Route::get('/searchBeneficiaryByName',[BeneficiaryController::class, 'searchBeneficiaryByName']);
    Route::post('/removeBeneficiaries/{id}',[BeneficiaryController::class, 'removeBeneficiaries']);
    Route::post('/updateBeneficiaries/{id}',[BeneficiaryController::class, 'updateBeneficiaries']);


// Fundraising
    Route::post('/store_fundraising', [FundraisingsController::class, 'store_fundraising']);
    Route::post('/update_fundraising/{id}', [FundraisingsController::class, 'update_fundraising']);
    Route::post('/delete_fundraising/{id}', [FundraisingsController::class, 'delete_fundraising']);



// Programs
    Route::post('/store_program', [ProgramsController::class, 'store_program']);
    Route::post('/update_program/{id}', [ProgramsController::class, 'update_program']);
    Route::post('/delete_program/{id}', [ProgramsController::class, 'delete_program']);



// Refer Beneficiary
    Route::post('/acceptReferOffer/{id}',[ReferOfferController::class, 'acceptReferOffer']);
    Route::post('/rejectReferOffer/{id}',[ReferOfferController::class, 'rejectReferOffer']);
    Route::get('/showAll',[ReferOfferController::class, 'showAll']);
    Route::get('/showOne/{id}',[ReferOfferController::class, 'showOne']);
    // show/{id}

// Posts
    Route::get('/adminShowAll', [PostController::class , 'adminShowAll']);
    Route::post('/addPost', [PostController::class , 'add']);
    Route::post('/updatePost/{id}', [PostController::class , 'update']);
    Route::post('/deletePost/{id}', [PostController::class , 'delete']);

// program donations

    // index on all programs
        Route::get('/index_program_donation', [ProgramDonationController::class, 'index_program_donation']);
        Route::post('/index_filter_date_program_donation', [ProgramDonationController::class, 'index_filter_date_program_donation']);
        Route::get('/index_filter_newest_program_donation', [ProgramDonationController::class, 'index_filter_newest_program_donation']);
        Route::get('/index_filter_amount_program_donation', [ProgramDonationController::class, 'index_filter_amount_program_donation']);
        Route::post('/index_filter_electronic_or_cash_payment_program_donation', [ProgramDonationController::class, 'index_filter_electronic_or_cash_payment_program_donation']);

    // show on specific program

        Route::get('/show_program_donation/{id}', [ProgramDonationController::class, 'show_program_donation']);
        Route::post('/show_filter_date_program_donation/{id}', [ProgramDonationController::class, 'show_filter_date_program_donation']);
        Route::get('/show_filter_newest_program_donation/{id}', [ProgramDonationController::class, 'show_filter_newest_program_donation']);
        Route::get('/show_filter_amount_program_donation/{id}', [ProgramDonationController::class, 'show_filter_amount_program_donation']);
        Route::post('/show_filter_electronic_or_cash_payment_program_donation/{id}', [ProgramDonationController::class, 'show_filter_electronic_or_cash_payment_program_donation']);


 // Fundraisng donations
            // index on all fundraisng
        Route::get('/index_fundraising_donation', [FundraisingDonationController::class, 'index_fundraising_donation']);
        Route::post('/index_filter_date_fundraising_donation', [FundraisingDonationController::class, 'index_filter_date_fundraising_donation']);
        Route::get('/index_filter_newest_fundraising_donation', [FundraisingDonationController::class, 'index_filter_newest_fundraising_donation']);
        Route::get('/index_filter_amount_fundraising_donation', [FundraisingDonationController::class, 'index_filter_amount_fundraising_donation']);
        Route::post('/index_filter_electronic_or_cash_payment_fundraising_donation', [FundraisingDonationController::class, 'index_filter_electronic_or_cash_payment_fundraising_donation']);

        // show on specific fundraisng

        Route::get('/show_fundraising_donation/{id}', [FundraisingDonationController::class, 'show_fundraising_donation']);
        Route::post('/show_filter_date_fundraising_donation/{id}', [FundraisingDonationController::class, 'show_filter_date_fundraising_donation']);
        Route::get('/show_filter_newest_fundraising_donation/{id}', [FundraisingDonationController::class, 'show_filter_newest_fundraising_donation']);
        Route::get('/show_filter_amount_fundraising_donation/{id}', [FundraisingDonationController::class, 'show_filter_amount_fundraising_donation']);
        Route::post('/show_filter_electronic_or_cash_payment_fundraising_donation/{id}', [FundraisingDonationController::class, 'show_filter_electronic_or_cash_payment_fundraising_donation']);


// History
    Route::get('/adminShowAllHistory', [HistoryController::class , 'adminShowAll']);
    Route::post('/addHistoryItem', [HistoryController::class , 'add']);
    Route::post('/updateHistoryItem/{id}', [HistoryController::class , 'update']);
    Route::post('/deleteHistoryItem/{id}', [HistoryController::class , 'delete']);


// Support
        //  Support caregory
    Route::post('/store_S_category', [SupportCategoryController::class, 'store_S_category']);
    Route::post('/update_S_category/{id}', [SupportCategoryController::class, 'update_S_category']);
    Route::post('/delete_S_category/{id}', [SupportCategoryController::class, 'delete_S_category']);

        // supports
    Route::get('/show_support/{id}', [SupportController::class, 'show_support']);
    Route::get('/index_support', [SupportController::class, 'index_support']);
    Route::get('/accept_support/{id}', [SupportController::class, 'accept_support']);
    Route::get('/refuse_support/{id}', [SupportController::class, 'refuse_support']);
    Route::get('/show_supports_accept', [SupportController::class, 'show_supports_accept']);
    Route::get('/show_supports_wait', [SupportController::class, 'show_supports_wait']);
    Route::get('/show_supports_refuse', [SupportController::class, 'show_supports_refuse']);


//Clothes
    Route::post('/addClothes', [ClothingController::class , 'addClothes']);
    Route::post('/takeClothes', [ClothingController::class , 'takeClothes']);
    Route::get('/showAllClothes', [ClothingController::class , 'showAllClothes']);
    Route::get('/showClothesArchive', [ClothingController::class , 'showClothesArchive']);

//Food
    Route::post('/addFood', [FoodController::class , 'addFood']);
    Route::post('/takeFood', [FoodController::class , 'takeFood']);
    Route::get('/showAllFood', [FoodController::class , 'showAllFood']);
    Route::get('/showFoodArchive', [FoodController::class , 'showFoodArchive']);

});

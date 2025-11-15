<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\V1\Auth\AuthCenterController;
use App\Http\Controllers\Api\V1\Auth\PasswordAuthController;
use App\Http\Controllers\Api\V1\Auth\OtpAuthController;
use App\Http\Controllers\Api\V1\Auth\SocialAuthController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});
//Signup
Route::group(['prefix' => 'v1'], function () {

    Route::group(['prefix' => '/auth'], function () {

        Route::controller(AuthCenterController::class)->group(function () {
            Route::post('/signup', 'signUp');
            Route::post('/signin/{provider?}', 'signIn');
            Route::middleware('auth:sanctum')->group(function () {
                Route::get('/user','authUser');
                Route::get('/signout','signOut');
            });
        });

        Route::controller(PasswordAuthController::class)->group(function () {
            Route::post('/password-signup', 'signUp');
            Route::post('/password-signin', 'signIn');
        });

        Route::controller(OtpAuthController::class)->group(function () {
            Route::post('/otp-signup', 'signUp');
            Route::post('/otp-signin', 'signIn');
        });

        Route::controller(SocialAuthController::class)->group(function () {
            Route::get('/social-signin/{provider}', 'signIn');
            Route::post('/social-signin/{provider}/callback', 'handleProviderCallback');
            Route::get('/social-signin/{provider}/callback', 'handleProviderCallback');
        });
    });

    Route::apiResource('/users', App\Http\Controllers\Api\V1\UserController::class);


    Route::apiResource('users', 'App\Http\Controllers\Api\V1\UserController');
        
    Route::apiResource('doctors', 'App\Http\Controllers\Api\V1\DoctorController');
        
    Route::apiResource('slots', 'App\Http\Controllers\Api\V1\SlotController');
        
    Route::apiResource('diseases', 'App\Http\Controllers\Api\V1\DiseaseController');
        
    Route::apiResource('patients', 'App\Http\Controllers\Api\V1\PatientController');
        
    Route::apiResource('appoinments', 'App\Http\Controllers\Api\V1\AppoinmentController');
        
    Route::apiResource('prescriptions', 'App\Http\Controllers\Api\V1\PrescriptionController');
        
    Route::apiResource('medicines', 'App\Http\Controllers\Api\V1\MedicineController');
        
    Route::apiResource('doctor-profile-details', 'App\Http\Controllers\Api\V1\DoctorProfileDetailController');
        
    Route::apiResource('bank-details', 'App\Http\Controllers\Api\V1\BankDetailController');
        
    Route::apiResource('medical-categories', 'App\Http\Controllers\Api\V1\MedicalCategoryController');
        
    Route::apiResource('medical-certificates', 'App\Http\Controllers\Api\V1\MedicalCertificateController');
        
    Route::apiResource('medical-specialities', 'App\Http\Controllers\Api\V1\MedicalSpecialityController');
        
    Route::apiResource('govt-details', 'App\Http\Controllers\Api\V1\GovtDetailController');
        
    Route::apiResource('doctor-bank-details', 'App\Http\Controllers\Api\V1\DoctorBankDetailController');
        
    Route::apiResource('doctor-medical-category', 'App\Http\Controllers\Api\V1\DoctorMedicalCategoryController');
        
    Route::apiResource('doctor-medical-certificates', 'App\Http\Controllers\Api\V1\DoctorMedicalCertificateController');
        
    Route::apiResource('doctor-medical-specialities', 'App\Http\Controllers\Api\V1\DoctorMedicalSpecialityController');
        
    Route::apiResource('doctor-govt-details', 'App\Http\Controllers\Api\V1\DoctorGovtDetailController');
        
    Route::apiResource('patient-relatives', 'App\Http\Controllers\Api\V1\PatientRelativeController');
        
    Route::apiResource('prescription-complains', 'App\Http\Controllers\Api\V1\PrescriptionComplainController');
        
    Route::apiResource('diagnosis', 'App\Http\Controllers\Api\V1\DiagnosiController');
        
    Route::apiResource('complains', 'App\Http\Controllers\Api\V1\ComplainController');
        
    Route::apiResource('prescription-medicines', 'App\Http\Controllers\Api\V1\PrescriptionMedicineController');
        
    Route::apiResource('prescription-dygnosis', 'App\Http\Controllers\Api\V1\PrescriptionDygnosiController');
        
    Route::apiResource('advices', 'App\Http\Controllers\Api\V1\AdviceController');
        
    Route::apiResource('featureflags', 'App\Http\Controllers\Api\V1\FeatureflagController');
        
    Route::apiResource('investigations', 'App\Http\Controllers\Api\V1\InvestigationController');
        
    Route::apiResource('notifications', 'App\Http\Controllers\Api\V1\NotificationController');
        
    //DYNAMIC_API

});





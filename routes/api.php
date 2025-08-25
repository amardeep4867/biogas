<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

//|-------------------------------with AuthCheck----------------------------------------------
Route::prefix('v1/inspector')->namespace('Api')->middleware('AuthCheck')->group(function () {
    Route::get('logout', 'AuthController@logout');
    Route::get('get-meta-data','GeneralController@getMetaData');
    Route::post('get-profile', 'InspectorController@getProfile');
    Route::post('get-inspection-list','InspectorController@getInspectionList');
    Route::post('get-inspection-detail','InspectorController@getInspectionDetail');
    Route::post('update-inspection-details','InspectorController@updateInspectionDetail');
    Route::post('get-application-list','InspectorController@getApplicationList');
    Route::post('get-application-detail','InspectorController@getApplicationDetail');
    Route::post('inspector-application-verification','InspectorController@applicationVerification');
    Route::post('get-dashboard-data','InspectorController@getDashboardData');
    Route::post('small-biogas-application-cancellation','InspectorController@smallBiogasApplicationCancellation');
    Route::post('small-biogas-application-final-inspection','InspectorController@smallBiogasApplicationFinalInspection');
    Route::post('get-small-biogas-completion-form','InspectorController@downloadCompletionForm');
   
});
//|-------------------------------with AuthCheck----------------------------------------------
Route::prefix('v1/installer')->namespace('Api')->middleware('AuthCheck')->group(function () {
    Route::post('get-dashboard-data','InstallerController@getDashboardData');
    Route::get('logout', 'AuthController@logout');
    Route::get('get-meta-data','GeneralController@getMetaData');
    Route::post('get-profile', 'InstallerController@getProfile');
    Route::post('update-profile', 'InstallerController@updateProfile');
    Route::post('change-password', 'InstallerController@changePassword');
    Route::post('get-application-list','InstallerController@getApplicationList');
    Route::post('get-application-detail','InstallerController@getApplicationDetail');
    Route::post('edit-smallgas-application-installer','InstallerController@editSmallGasApplicationInstaller');
    Route::post('add-edit-bank-detail','InstallerController@addEditBankDetail');
    Route::post('get-bank-details','InstallerController@getBankDetail');
    Route::get('get-small-biogas-application-cancel-reason-list','InstallerController@smallBiogasApplicationCancelReasonList');
    Route::post('small-biogas-application-cancellation','InstallerController@smallBiogasApplicationCancellation');
    Route::post('installer-application-verification','InstallerController@applicationVerification');
    Route::get('get-biogas-plant-type','InstallerController@biogasPlantTypeList');
    Route::post('upload-site-photo-before-installation','InstallerController@uploadSitePhotoBeforeInstallation');
    Route::post('upload-site-photo-after-installation','InstallerController@uploadSitePhotoAfterInstallation');
    Route::post('small-biogas-plant-information','InstallerController@smallBiogasPlantInformation');
    Route::post('get-complain-list','InstallerController@getComplainList');
    Route::post('get-complain-detail','InstallerController@getComplainDetail');
    Route::post('send-otp-installer','InstallerController@sendOtpByInstaller');
    Route::post('otp-verified-installer','InstallerController@OTPVerifiedByInstaller');
});
///-----------------Beneficiary--------------------------------------------------//
Route::prefix('v1/beneficiary')->namespace('Api')->middleware('AuthCheck')->group(function () {
    Route::get('logout', 'AuthController@logout');
    Route::post('add-edit-small-biogas-form','BeneficiaryController@addEditSmallBiogasForm');
    Route::post('get-small-biogas-data','BeneficiaryController@getSmallBiogasData');
    Route::post('add-edit-medium-below-form','BeneficiaryController@addEditMediumBelowForm');
    Route::post('get-medium-below-biogas-data','BeneficiaryController@getMediumBelowBiogasData');  
    Route::post('get-dashboard-data','BeneficiaryController@getDashboardData');
    Route::post('add-edit-medium-above-form','BeneficiaryController@addEditMediumAboveForm');
    Route::post('get-medium-above-biogas-data','BeneficiaryController@getMediumAboveBiogasData');
    Route::post('get-medium-above-biogas-data','BeneficiaryController@getMediumAboveBiogasData');
    Route::post('get-track-application','BeneficiaryController@getTrackApplication'); 
    Route::post('get-partial-approved-small-biogas-sna','BeneficiaryController@getPartialApprovedSmallBiogasSNA');
    Route::post('add-edit-bank-detail','BeneficiaryController@addEditBankDetail');
    Route::post('get-bank-details','BeneficiaryController@getBankDetail'); 
    Route::post('get-complain-list','BeneficiaryController@getComplainList');
    Route::post('add-complain','BeneficiaryController@addComplain'); 
    Route::post('get-complain-detail','BeneficiaryController@getComplainDetail');    
    
});

//|---------------------------------General APIs----------------------------------------------
Route::prefix('v1')->namespace('Api')->group(function () {
    Route::post('forgot-password', 'AuthController@forgotPassword');
    Route::post('reset-password', 'AuthController@resetPassword');
//    Route::post('installer/login', 'AuthController@login');
//    Route::post('inspector/login', 'AuthController@login');
    //SANJEEV Working
    Route::post('beneficiary/login', 'AuthController@beneficiarylogin');
    Route::post('beneficiary/login-otp', 'AuthController@beneficiaryotp');
    Route::post('installer/login', 'AuthController@installerlogin');
    Route::post('installer/login-otp', 'AuthController@installerotp');
    Route::post('inspector/login-otp', 'AuthController@inspectorotp');
    Route::post('inspector/login', 'AuthController@inspectorlogin');
    
    
    Route::post('get-state', 'GeneralController@getStates');
    Route::post('get-district', 'GeneralController@getDistricts');
    Route::post('beneficiary/registration-otp', 'AuthController@opts');
    Route::post('beneficiary/registration', 'AuthController@userRegistration');
    Route::post('get-sub-district', 'GeneralController@getSubDistricts');
    Route::post('get-block', 'GeneralController@getBlocks');
    Route::post('get-village', 'GeneralController@getVillages');
    Route::post('get-localbody-type', 'GeneralController@getLocalbodyType');
    Route::post('get-categories', 'GeneralController@getCategories');
    Route::post('get-panchayat', 'GeneralController@getPanchayat');
    Route::post('get-ward', 'GeneralController@getWard');
    Route::post('get-purpose', 'GeneralController@getPurpose');
    Route::post('upload-file','GeneralController@uploadFileBiogas');
    Route::post('feedback','GeneralController@feedback');
    Route::get('get-working-status', 'GeneralController@workingStatus');
    Route::get('get-complain-reasons', 'GeneralController@complainReasons');
    Route::get('get-complain-type', 'GeneralController@complainType');
    Route::get('get-biogas-type', 'GeneralController@biogasType');
    Route::get('get-prerequisites-complain-modules', 'GeneralController@getPrerequisitesComplainModules');

   
});
Route::prefix('v1')->namespace('Api')->middleware('AuthCheck')->group(function () {
    Route::get('get-document/{consumerId}/{folder}/{filename}/{maintenanceRegistryCode?}','GeneralController@getDocument');
    Route::get('get-public-image/{filepath}','GeneralController@getImages');    
});

Route::prefix('v1')->group(function () {
    Route::any('{route}/{param?}', function(){
        return response()->json(['success' => 0, 'msg' => 'Invalid Endpoint!', 'result' => []], 404);
    });
});
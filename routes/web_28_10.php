<?php

use App\Models\State;
use Illuminate\Support\Facades\Route;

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

Route::view('/', 'frontend.home')->name('home');
Route::view('how-it-works','frontend.howItWorks')->name('how-it-works');
Route::view('about-the-programmes','frontend.aboutTheProgrammes')->name('about-the-programmes');// blade file m url:: to kr k url access krege
Route::view('downloads','frontend.downloads')->name('downloads');
Route::view('faqs','frontend.faqs')->name('faqs');
Route::view('privacy-policy','frontend.privacyPolicy')->name('privacy-policy');
Route::view('terms-of-use','frontend.termsOfUse')->name('terms-of-use');
Route::view('contact-us','frontend.contactUs')->name('contact-us');
Route::view('sandes','frontend.sandes')->name('sandes');
Route::match(['post','get'], '/test-sandes-app','HomeController@testSandes');
Route::match(['post', 'get'], 'consumer-interest-form', 'HomeController@consumerInterestForm');

Auth::routes();

// MNRE Routes
Route::group(['prefix' => 'mnre', 'as' => 'mnre.', 'namespace' => 'Backend\Mnre', 'middleware' => 'auth:mnre'], function () {
    Route::get('/', 'MainController@index')->name('dashboard');
    Route::match(['get', 'post'], '/edit-profile', 'MainController@editProfile');
    Route::match(['get', 'post'], '/change-password', 'MainController@changePassword');

    /************* Audit Trail*******Added by Ekta**********/
    Route::match(['get', 'post'],'/audit-trail','MainController@userAuditTrail')->name('audit.trail');
/**************************SmallBiogasPlant*************Added by ekta25/08/2022*************/
    Route::any('small-biogas-list', 'MainController@smallBiogasList');
    Route::get('small-biogas/{id}','MainController@displaysmallBiogasData');
    Route::get('medium-biogas-10KW-list', 'MainController@mediumBiogasListBelow10KW');
    Route::get('displayBelow10KW/{id}','MainController@displayBiogasBelow10KW');
    Route::get('viewAbove-10KW','MainController@viewAbove10KW');
    Route::get('displayAbove10KW/{id}','MainController@displayBiogasAbove10KW');



    /************* Audit Trail*******************/
    Route::get('mnre-user-list', 'MainController@mnreUsers');
    Route::any('create-mnre-user', 'MainController@createMnreUser');
    Route::any('edit-mnre-user/{id}', 'MainController@editMnreUser');
    Route::get('state-implementing-agency-detail/{id}', 'MainController@stateImplementingAgencyDetail');

    Route::any('state-implementing-agency-list', 'MainController@stateImplementingAgencyList');
    Route::match(['get', 'post'], 'create-state-implementing-agency', 'MainController@createStateImplementingAgency');
    Route::get('state-implementing-agency/{id}/edit', 'MainController@stateImplementingAgencyEdit');
    Route::get('state-implementing-agency-detail/{id}', 'MainController@stateImplementingAgencyDetail');

    Route::any('localbody-list', 'MainController@localbodyList');
    Route::match(['get', 'post'], 'create-localbody', 'MainController@createLocalbody');
    Route::get('localbody/{id}/edit', 'MainController@localbodyEdit');
    Route::get('localbody-detail/{id}', 'MainController@localbodyDetail');

    Route::any('installer-list', 'MainController@installerList');
    Route::match(['get', 'post'], 'create-installer', 'MainController@createInstaller');
    Route::get('installer/{id}/edit', 'MainController@installerEdit');
    Route::get('installer-detail/{id}', 'MainController@installerDetail');

    Route::any('inspector-list', 'MainController@inspectorList');
    Route::match(['get', 'post'], 'create-inspector', 'MainController@createInspector');
    Route::get('inspector/{id}/edit', 'MainController@inspectorEdit');
    Route::get('inspector-detail/{id}', 'MainController@inspectorDetail');

    Route::post('upload-excel', 'MainController@uploadExcel');
    Route::get('download-file', 'MainController@getDownload');

    Route::any('consumer-list', 'MainController@consumerList');
    Route::get('consumer-detail/{id}', 'MainController@consumerDetail');
    Route::get('consumer-list/{status}', 'MainController@consumerListWithStatus');
    Route::get('consumer-request/{id}/approval', 'MainController@consumerRequestApproval');

    Route::any('systems', 'MainController@systems');
    Route::any('add-edit-system/{id}', 'MainController@addEditSystem');

    Route::get('preview-docs/{consumerId}/{folder}/{file}/{maintenanceCode?}', 'MainController@previewDocs');
    Route::get('download-docs/{consumerId}/{folder}/{file}/{maintenanceCode?}', 'MainController@downloadDoc');

    Route::any('system-maintenance', 'MainController@systemMaintenance');
    Route::any('maintenance-records/{systemId}', 'MainController@maintenanceRecords');
    Route::any('maintenance-record/{maintenanceId}', 'MainController@maintenanceRecordDetail');

    Route::post('add-remarks', 'MainController@addRemarksSmall');
    Route::post('save', 'MainController@saveRemarks');

    Route::post('medium/below/add-remarks', 'MainController@addRemarksBelow');
    Route::post('medium/below/save', 'MainController@saveBelowRemarks');

    Route::post('medium/above/add-remarks', 'MainController@addRemarksAbove');
    Route::post('medium/above/save', 'MainController@saveAboveRemarks');
});


// STATE IMPLEMENTING AGENCY Routes
Route::group(['prefix' => 'state-implementing-agency', 'as' => 'state-implementing-agency.', 'namespace' => 'Backend\SIA', 'middleware' => 'auth:state-implementing-agency'], function () {
    Route::get('/', 'MainController@index')->name('dashboard');
    Route::match(['get', 'post'], '/edit-profile', 'MainController@editProfile');
    Route::match(['get', 'post'], '/change-password', 'MainController@changePassword');

    Route::get('localbody-list', 'MainController@localbodyList');
    Route::match(['get', 'post'], 'create-localbody', 'MainController@createLocalbody');
    Route::get('localbody/{id}/edit', 'MainController@localbodyEdit');
    Route::get('localbody-detail/{id}', 'MainController@localbodyDetail');

    Route::any('installer-list', 'MainController@installerList');
    Route::match(['get', 'post'], 'create-installer', 'MainController@createInstaller');
    Route::get('installer-detail/{id}', 'MainController@installerDetail');
    Route::get('installer/{id}/edit', 'MainController@installerEdit');
    Route::get('installer-association/{id}', 'MainController@installerAssociation');
    Route::get('installer-blacklist/{id}', 'MainController@installerBlacklist');

    Route::any('inspector-list', 'MainController@inspectorList');
    Route::match(['get', 'post'], 'create-inspector', 'MainController@createInspector');
    Route::get('inspector-detail/{id}', 'MainController@inspectorDetail');
    Route::get('inspector/{id}/edit', 'MainController@inspectorEdit');
    Route::get('inspector-association/{id}', 'MainController@inspectorAssociation');
    Route::get('inspector-blacklist/{id}', 'MainController@inspectorBlacklist');

    Route::any('consumer-list/', 'MainController@consumerList');
    Route::get('consumer-detail/{id}', 'MainController@consumerDetail');
    Route::get('consumer-request/{id}/approval', 'MainController@consumerRequestApproval');
    Route::post('consumer/{id}/installer-association', 'MainController@consumerInstallerAssociation');

    Route::any('systems', 'MainController@systems');
    Route::any('add-edit-system/{id}', 'MainController@addEditSystem');
    Route::get('system/{id}/{action}', 'MainController@systemAction');
    Route::post('system/{id}/modifications', 'MainController@systemModification');
    Route::post('system-allot-inspector/{systemId}', 'MainController@allotInspectorToSystem');
    Route::get('system/{id}/complete/{action}', 'MainController@systemFinalAction');

    Route::post('modification-feedback', 'MainController@modificationFeedback');

    Route::get('preview-docs/{consumerId}/{folder}/{file}/{maintenanceCode?}', 'MainController@previewDocs');
    Route::get('download-docs/{consumerId}/{folder}/{file}/{maintenanceCode?}', 'MainController@downloadDoc');

    Route::any('system-maintenance', 'MainController@systemMaintenance');
    Route::any('maintenance-records/{systemId}', 'MainController@maintenanceRecords');
    Route::any('maintenance-record/{maintenanceId}', 'MainController@maintenanceRecordDetail');

     ///sanjeev work
     Route::any('small-biogas-list', 'MainController@smallBiogasList');
     Route::get('small-biogas/{id}','MainController@displaysmallBiogasData');
     Route::any('medium-biogas-10KW-list', 'MainController@mediumBiogasListBelow10KW');
    Route::get('displayBelow10KW/{id}','MainController@displayBiogasBelow10KW');
    Route::any('viewAbove-10KW','MainController@viewAbove10KW');
    Route::get('displayAbove10KW/{id}','MainController@displayBiogasAbove10KW');
     Route::post('add-remarks', 'MainController@addRemarksSmall');
     Route::post('save', 'MainController@saveRemarks');
 
     Route::post('medium/below/add-remarks', 'MainController@addRemarksBelow');
     Route::post('medium/below/save', 'MainController@saveBelowRemarks');
 
     Route::post('medium/above/add-remarks', 'MainController@addRemarksAbove');
     Route::post('medium/above/save', 'MainController@saveAboveRemarks');
});


// LOCALBODY Routes
Route::group(['prefix' => 'localbody', 'as' => 'localbody.', 'namespace' => 'Backend\Localbody', 'middleware' => 'auth:localbody'], function () {
    Route::get('/', 'MainController@index')->name('dashboard');
    Route::match(['get', 'post'], '/edit-profile', 'MainController@editProfile');
    Route::match(['get', 'post'], '/change-password', 'MainController@changePassword');

    Route::any('installer-list', 'MainController@installerList');
    Route::any('inspector-list', 'MainController@inspectorList');
    Route::get('installer-detail/{id}', 'MainController@installerDetail');
    Route::get('inspector-detail/{id}', 'MainController@inspectorDetail');

    Route::any('consumer-list/', 'MainController@consumerList');
    Route::get('consumer-detail/{id}', 'MainController@consumerDetail');

    Route::any('systems', 'MainController@systems');
    Route::any('add-edit-system/{id}', 'MainController@addEditSystem');

    Route::any('system-maintenance', 'MainController@systemMaintenance');
    Route::any('maintenance-records/{systemId}', 'MainController@maintenanceRecords');
    Route::any('maintenance-record/{maintenanceId}', 'MainController@maintenanceRecordDetail');

    Route::get('preview-docs/{consumerId}/{folder}/{file}/{maintenanceCode?}', 'MainController@previewDocs');
    Route::get('download-docs/{consumerId}/{folder}/{file}/{maintenanceCode?}', 'MainController@downloadDoc');
});


// INSTALLER Routes
Route::group(['prefix' => 'installer', 'as' => 'installer.', 'namespace' => 'Backend\Installer', 'middleware' => 'auth:installer'], function () {
    Route::get('/', 'MainController@index')->name('dashboard');
    Route::match(['get', 'post'], '/edit-profile', 'MainController@editProfile');
    Route::match(['get', 'post'], '/change-password', 'MainController@changePassword');

    Route::match(['post', 'get'], 'consumer-interest-form', 'MainController@consumerInterestForm');

    Route::any('systems', 'MainController@systems');
    Route::any('add-edit-system/{id}', 'MainController@addEditSystem');

    Route::get('preview-docs/{consumerId}/{folder}/{file}/{maintenanceCode?}', 'MainController@previewDocs');
    Route::get('download-docs/{consumerId}/{folder}/{file}/{maintenanceCode?}', 'MainController@downloadDoc');

    Route::any('system-maintenance', 'MainController@systemMaintenance');
    Route::any('maintenance-records/{systemId}', 'MainController@maintenanceRecords');
    Route::any('maintenance-record/{maintenanceId}', 'MainController@maintenanceRecordDetail');
});


// INSPECTOR Routes
Route::group(['prefix' => 'inspector', 'as' => 'inspector.', 'namespace' => 'Backend\Inspector', 'middleware' => 'auth:inspector'], function () {
    Route::get('/', 'MainController@index')->name('dashboard');
    Route::match(['get', 'post'], '/edit-profile', 'MainController@editProfile');
    Route::match(['get', 'post'], '/change-password', 'MainController@changePassword');

    Route::any('systems', 'MainController@systems');
    Route::any('add-edit-system/{id}', 'MainController@addEditSystem');
    Route::post('update-inspection/{id}', 'MainController@updateInspection');

    Route::get('preview-docs/{consumerId}/{folder}/{file}/{maintenanceCode?}', 'MainController@previewDocs');
    Route::get('download-docs/{consumerId}/{folder}/{file}/{maintenanceCode?}', 'MainController@downloadDoc');
});
// BENEFICIARY Routes
Route::group(['prefix' => 'beneficiary', 'as' => 'beneficiary.', 'namespace' => 'Backend\Beneficiary', 'middleware' => 'auth:beneficiary'], function () {
Route::get('/', 'MainController@index')->name('dashboard');
Route::match(['post', 'get'], '/smallBiogasPlants', 'MainController@smallBiogasPlants');
Route::match(['post', 'get'], '/mediumBiogasPlants', 'MainController@mediumBiogasPlantsBelow10KW');
Route::match(['post', 'get'], '/mediumBiogasPlantsAbove10KW', 'MainController@mediumBiogasPlantsAbove10KW');
Route::get('preview-docs/{folder}/{file}', 'MainController@previewDocs');
Route::post('/feedbackForm','MainController@feedbackForm');
// Route::get('/priview-SBP', 'MainController@SBPPreview');


});


Route::group(['prefix' => 'ajax'], function () {
    Route::get('fetchCities/{state}', 'AjaxController@getDistrictsByState');
    Route::get('fetchSubDistricts/{district}', 'AjaxController@getSubDistrictsByDistrict');
    Route::get('fetchSubDistrictsByVillage/{village}', 'AjaxController@fetchSubDistrictsByVillage');
    Route::get('fetchDistrictBySubDiscrict/{subDistrict}', 'AjaxController@fetchDistrictBySubDiscrict');
    Route::get('fetchStateByDiscrict/{district}', 'AjaxController@fetchStateByDiscrict');
    Route::get('setOrEditPriority/{systemId}/{priority}', 'AjaxController@setOrEditPriority');

    Route::post('addEditSystem', 'AjaxController@addEditSystem');
    //Added by Ekta
    
    
    Route::get('SubDistricts/{districtID}', 'AjaxController@getSubDistrictsByDistrict');
    Route::get('block/{blockID}', 'AjaxController@getBlockByDistricts');
    Route::get('village/{villageID}', 'AjaxController@getVillageBySubDistict');
    // localbodies and ward add krna h
    Route::get('panchayat/{panchayatID}/{stateId}', 'AjaxController@getpanchayatByState');
    Route::get('ward/{wardID}', 'AjaxController@getwardByPanchayat');
    Route::get('send-otp/{number}','beneficiaryRegisterController@sendOTP');
    Route::get('verify-otp/{number}/{otp}','beneficiaryRegisterController@verifyOTP');
    Route::get('login-otp/{number}','beneficiaryRegisterController@loginOtp');
    Route::get('user-verify-otp/{number}/{otp}','beneficiaryRegisterController@userOTPVerified');

});
Route::get('/district/{stateId}','AjaxController@getDistrictsByState');
/************************testing*******************/
Route::match(['post', 'get'], 'reset-user-password','ResetPassController@sendOtpToUser')->name('reset.password');
//Route::get("/reset-user-password",'ResetPassController@reset_password_user')->name('reset.password');
//Route::post("/send-otp-user",'ResetPassController@sendOtpToUser');

Route::match(['post' , 'get'],'verify-otp','ResetPassController@checkOtp');
// Route::get("/verify-otp",'ResetPassController@verifyOtp');
// Route::post("/check-otp",'ResetPassController@checkOtp');

Route::match(['post','get'],'change-password','ResetPassController@updatePassword');

// Route::get("/change-password",'ResetPassController@changePassword');
// Route::post("/update-password",'ResetPassController@updatePassword');
Route::get('almm','ResetPassController@almmForm');
Route::get('almmPdf','ResetPassController@almmPdfForm')->name('almmPdf');
//Route::get('pdfview',array('as'=>'pdfview','uses'=>'ResetPassController@pdfview'));
//Route::get('developerDetails','ResetPassController@developerDetailsForm');
Route::match(['post','get'],'developerData','ResetPassController@developerData');
Route::get('developerData/Edit/{id}','ResetPassController@developerData');


Route::get('viewDeveloperData','ResetPassController@viewDeveloperData');
Route::get('deleteDeveloperData/Delete/{delete_id}','ResetPassController@deleteDeveloperData');


/*********************2nd form***********************/
Route::match(['post', 'get'],'solarProjectData','ResetPassController@solarProjectData');
Route::get('viewsolarData','ResetPassController@viewsolarData');

/*************************BIOGAS***************************/
Route::get('annexure1','ResetPassController@submissionForm');
Route::get('annexure3','ResetPassController@annexure3Form');
Route::get('annexure4','ResetPassController@annexure4Form');

/************************NewSchemeController added by ekta 24/08/2022********************/
// Route::match(['post', 'get'], 'smallBiogasPlants', 'NewSchemeController@smallBiogasPlants');
// Route::match(['post', 'get'], 'mediumBiogasPlants', 'NewSchemeController@mediumBiogasPlantsBelow10KW');
// Route::match(['post', 'get'], 'mediumBiogasPlantsAbove10KW', 'NewSchemeController@mediumBiogasPlantsAbove10KW');

/*****************************Testing******************************/
Route::get( 'array-testing','ResetPassController@arrayTest');
// Route::get('home-page-design','ResetPassController@homePageDesign');
/***********************New Registration************************ */
Route::match(['post', 'get'], 'user-registration', 'beneficiaryRegisterController@userRegistration');
Route::match(['post', 'get'], 'log-in', 'beneficiaryRegisterController@UserLogIn');

Route::get('/cache-clear', function() {
    Artisan::call('cache:clear');
    Artisan::call('route:cache');
    Artisan::call('config:cache');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');
    dd("cache clear All");
});


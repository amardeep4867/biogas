<?php

use App\Http\Controllers\NotificationController;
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

Route::get('/', 'HomeController@index')->name('home');
Route::get('how-it-works', 'HomeController@howItWorks')->name('how-it-works');
Route::get('about-the-programmes', 'HomeController@aboutTheProgrammes')->name('about-the-programmes');
Route::get('downloads', 'HomeController@downloads')->name('downloads');
Route::get('help-desk', 'HomeController@helpDesk')->name('help-desk');
Route::get('faqs', 'HomeController@faqs')->name('faqs');
Route::any('feedback', 'HomeController@feedback')->name('feedback');
Route::get('privacy-policy', 'HomeController@privacyPolicy')->name('privacyPolicy');
Route::get('terms-of-use', 'HomeController@termsOfUse')->name('termsOfUse');
Route::get('sandeshapp', 'HomeController@sandeshapp')->name('sandeshapp');
Route::get('export', 'HomeController@export');
Route::get('gallery', 'HomeController@gallery');
// Route::get('/phpinfo', function () {
//     phpinfo();
// });

Auth::routes();

Route::get(' ', array('as' => 'pdfview', 'uses' => 'ResetPassController@pdfview'));

// MNRE Routes
Route::group(['prefix' => 'mnre', 'as' => 'mnre.', 'namespace' => 'Backend\Mnre', 'middleware' => ['auth:mnre', 'check.password.updated']], function () {
  Route::any('/', 'MainController@index')->name('dashboard');
  Route::match(['get', 'post'], '/edit-profile', 'MainController@editProfile');
  Route::match(['get', 'post'], '/change-password', 'MainController@changePassword')->name('password.change');
  Route::get('pdfview', array('as' => 'pdfview', 'uses' => 'ResetPassController@pdfview'));
  Route::get('export-users', 'MainController@exportUsers');
  Route::any('audit-trail', 'MainController@userAuditTrail');
  Route::any('audit-trail-new', 'MainController@userAuditTrailNew');

  Route::any('small-biogas-list', 'MainController@smallBiogasList');
  Route::get('small-biogas/{id}', 'MainController@displaysmallBiogasData');
  Route::get('medium-biogas-10KW-list', 'MainController@mediumBiogasListBelow10KW');
  Route::get('displayBelow10KW/{id}', 'MainController@displayBiogasBelow10KW');
  Route::get('viewAbove-10KW', 'MainController@viewAbove10KW');
  Route::get('displayAbove10KW/{id}', 'MainController@displayBiogasAbove10KW');
  /************* Audit Trail*******************/
  Route::get('mnre-user-list', 'MainController@mnreUsers');
  Route::any('create-mnre-user', 'MainController@createMnreUser');
  Route::any('edit-mnre-user/{id}', 'MainController@editMnreUser');
  Route::get('state-implementing-agency-detail/{id}', 'MainController@stateImplementingAgencyDetail');

  Route::any('state-implementing-agency-list', 'MainController@stateImplementingAgencyList');
  Route::match(['get', 'post'], 'create-state-implementing-agency', 'MainController@createStateImplementingAgency');
  Route::get('state-implementing-agency/{id}/edit', 'MainController@stateImplementingAgencyEdit');
  Route::get('state-implementing-agency-detail/{id}', 'MainController@stateImplementingAgencyDetail');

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
  Route::get('preview-docs/{consumerId}/{folder}/{file}/{maintenanceCode?}', 'MainController@previewDocs');
  Route::get('download-docs/{consumerId}/{folder}/{file}/{maintenanceCode?}', 'MainController@downloadDoc');
  Route::post('add-remarks', 'MainController@addRemarksSmall');
  Route::post('save', 'MainController@saveRemarks');
  Route::post('medium/below/add-remarks', 'MainController@addRemarksBelow');
  Route::post('medium/below/save', 'MainController@saveBelowRemarks');
  Route::post('medium/above/add-remarks', 'MainController@addRemarksAbove');
  Route::post('medium/above/save', 'MainController@saveAboveRemarks');
  Route::get('update-customertesting', 'MainController@updatecustomer');

  //Route::resource('manage-target-list', 'ManageTargetController');

  Route::post('getSNA', 'ManageTargetController@getSNA');
  Route::any('manage-target-list', 'ManageTargetController@index');
  Route::match(['get', 'post'], 'create-manage-target', 'ManageTargetController@create');
  Route::match(['get', 'post'], 'save-manage-target', 'ManageTargetController@store');
  Route::get('manage-target-list/{id}/edit', 'ManageTargetController@edit');
  Route::match(['get', 'post'], 'update-manage-target/{id}', 'ManageTargetController@update');
  // Route::get('manage-target-list/{id}', 'ManageTargetController@stateImplementingAgencyDetail');
  Route::post('deleteTarget', 'ManageTargetController@destroy');
  Route::get('manage-target/downloadPDF', 'ManageTargetController@downloadPDF');
  Route::any('report-small-biogas', 'ReportsMnreController@reportSmallBiogas');
  Route::any('previewSmallBiogasReportMNRE', 'ReportsMnreController@previewSmallBiogasReportMNRE');
  Route::any('markStatusSmallBiogasReportMNRE', 'ReportsMnreController@markStatusSmallBiogasReportMNRE');
  Route::any('report-medium-below10kw-biogas', 'ReportsMnreController@reportMediumBelow10kwBiogas');
  Route::any('previewMediumBelow10kwBiogasReportMNRE', 'ReportsMnreController@previewMediumBelow10kwBiogasReportMNRE');
  Route::any('markStatusMediumBelow10kwBiogasReportMNRE', 'ReportsMnreController@markStatusMediumBelow10kwBiogasReportMNRE');
  Route::any('report-medium-above10kw-biogas', 'ReportsMnreController@reportMediumAbove10kwBiogas');
  Route::any('previewMediumAbove10kwBiogasReportMNRE', 'ReportsMnreController@previewMediumAbove10kwBiogasReportMNRE');
  Route::any('markStatusMediumAbove10kwBiogasReportMNRE', 'ReportsMnreController@markStatusMediumAbove10kwBiogasReportMNRE');
  Route::any('beneficiary-list', 'MainController@beneficiaryList');
  Route::any('view-small-biogas-list', 'MainController@viewSmallBiogasList');
  Route::any('view-small-biogas-old-list', 'MainController@viewSmallBiogasOldList');
  Route::any('view-medium-biogas-upto10kw-list', 'MainController@viewMediumBiogasUpto10kwList');
  Route::any('view-medium-biogas-above10kw-list', 'MainController@viewMediumBiogasAbove10kwList');
  Route::any('viewPopupSmallBiogasList', 'MainController@viewPopupSmallBiogasList');
  Route::any('viewPopupMediumBiogasUpto10List', 'MainController@viewPopupMediumBiogasUpto10List');
  Route::any('viewPopupMediumBiogasAbove10List', 'MainController@viewPopupMediumBiogasAbove10List');
  Route::get('preview-docs-beneficiary/{folder}/{file}', 'MainController@previewDocsBeneficiary');
  Route::post('mnre-add-small-biogas-remarks', 'ReportsMnreController@mnreAddSmallBiogasRemarks');
  Route::post('mnre-add-medium-biogas-upto10-remarks', 'ReportsMnreController@mnreAddMediumBiogasUpto10Remarks');
  Route::post('mnre-add-medium-biogas-above10-remarks', 'ReportsMnreController@mnreAddMediumBiogasAbove10Remarks');
  Route::any('feedback', 'MainController@feedback');

  Route::any('track-application-small/{id}', 'TrackApplicationController@trackApplicationSmall');
  Route::any('track-application-medium-upto10kw/{id}', 'TrackApplicationController@trackApplicationMediumUpto10kw');
  Route::any('track-application-medium-above10kw/{id}', 'TrackApplicationController@trackApplicationMediumAbove10kw');

  Route::any('small-biogas-status-application/{type}', 'MainController@smallBiogasStatusApplication');
  Route::any('medium-upto10KW-biogas-status-application/{type}', 'MainController@mediumUpto10KWBiogasStatusApplication');
  Route::any('medium-above10KW-biogas-status-application/{type}', 'MainController@mediumAbove10KWBiogasStatusApplication');
  //Route::any('report-small-biogas', 'ReportsMnreController@ReportsMnreController');
  // Route::any('report-small-biogas', 'ReportsMnreController@ReportsMnreController');
  Route::any('monthly-report-small-biogas-plant-list', 'ReportsMnreController@monthlyReportSmallBiogasList');
  Route::any('monthly-report-small-biogas-plant-list/{id}/view', 'ReportsMnreController@monthlyReportSmallBiogasListView');
  Route::any('monthlyReportSmallBiogasStatus/{id}', 'ReportsMnreController@monthlyReportSmallBiogasStatus');
  Route::any('dbt', 'DbtController@index');
  Route::any('dbtMnreList', 'DbtController@dbtMnreList');
  Route::match(['get', 'post'], 'create-dbt', 'DbtController@create');
  Route::match(['get', 'post'], 'save-dbt', 'DbtController@store');
  Route::get('dbt/{id}/edit', 'DbtController@dbtEdit');
  Route::get('dbt/{id}/view', 'DbtController@dbtView');
  Route::any('send-dbt', 'DbtController@sendDBT');
  Route::get('get-dbt-data', 'DbtController@getDBTData');
  Route::any('dbt-insert-data', 'DbtController@insertData');
  Route::get('generate-dbt-data', 'DbtController@generateDBTData');

  Route::any('sna/change-status', 'MainController@changeStatus');
  Route::post('ajax-complain-detail', 'MainController@complainDetail');
  Route::get('notification-list', 'MainController@notificationList');
  Route::get('report', 'MainController@reportList');
  Route::any('dbtDownload', 'DbtController@dbtDownload');
  Route::any('get-district-dbt', 'DbtController@getDistrictByStateDBT');

  Route::any('monthly-report-small-biogas-plant', 'ReportsMnreController@monthlyReportSmallBiogas');
  Route::get('ajax-monthly-report-small-biogas-plant-download', 'ReportsMnreController@ajaxMonthlyReportSmallBiogasDownload');
  Route::any('ajax-monthly-report-small-biogas-plant', 'ReportsMnreController@ajaxMonthlyReportSmallBiogas');
  Route::any('getApplicationActiondata', 'ReportsMnreController@getApplicationActiondata');
  Route::get('downloadApplicationActiondata', 'ReportsMnreController@downloadApplicationActiondata');
  Route::any('yearly-report-small-biogas-plant', 'ReportsMnreController@yearlyReportSmallBiogas');
  Route::any('ajax-year-wise-small-biogas-plant', 'ReportsMnreController@ajaxYearlyReportSmallBiogas');
  Route::any('ajax-get-states-by-sna', 'ReportsMnreController@ajaxGetStatesBySna');


  // Route to show all notifications
  Route::get('/notifications', [NotificationController::class, 'showAll'])->name('notifications.all');
  Route::get('/notifications/unreadNotification', [NotificationController::class, 'unreadNotification'])->name('notifications.unreadNotification');
  Route::get('/notifications/{id}', [NotificationController::class, 'show'])->name('notifications.show');
});


// STATE IMPLEMENTING AGENCY Routes
Route::group(['prefix' => 'state-implementing-agency', 'as' => 'state-implementing-agency.', 'namespace' => 'Backend\SIA', 'middleware' => ['auth:state-implementing-agency', 'check.password.updated']], function () {
  Route::any('/', 'MainController@index')->name('dashboard');
  Route::match(['get', 'post'], '/edit-profile', 'MainController@editProfile');
  Route::match(['get', 'post'], '/change-password', 'MainController@changePassword')->name('password.change');

  Route::get('localbody-list', 'MainController@localbodyList');
  Route::match(['get', 'post'], 'create-localbody', 'MainController@createLocalbody');
  Route::get('localbody/{id}/edit', 'MainController@localbodyEdit');
  Route::get('localbody-detail/{id}', 'MainController@localbodyDetail');

  Route::any('installer-list', 'MainController@installerList');
  Route::match(['get', 'post'], 'create-installer', 'MainController@createInstaller');
  Route::get('installer/{id}/edit', 'MainController@installerEdit');
  Route::get('installer-detail/{id}', 'MainController@installerDetail');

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
  Route::get('small-biogas/{id}', 'MainController@displaysmallBiogasData');
  Route::get('download-small-biogas/{id}/downloadPDF', 'MainController@downloadSmallBiogasApplicationPDF');
  Route::any('medium-biogas-10KW-list', 'MainController@mediumBiogasListBelow10KW');
  Route::get('displayBelow10KW/{id}', 'MainController@displayBiogasBelow10KW');
  Route::any('viewAbove-10KW', 'MainController@viewAbove10KW');
  Route::get('displayAbove10KW/{id}', 'MainController@displayBiogasAbove10KW');
  Route::post('assignInstallerSmallBiogas', 'MainController@assignInstallerSmallBiogas');
  Route::post('save', 'MainController@saveRemarks');

  Route::post('medium/below/add-remarks', 'MainController@addRemarksBelow');
  Route::post('medium/below/save', 'MainController@saveBelowRemarks');

  Route::post('medium/above/add-remarks', 'MainController@addRemarksAbove');
  Route::post('medium/above/save', 'MainController@saveAboveRemarks');
  //Report section
  Route::any('reports-small-biogas', 'ReportsSNAController@reportsSmallBiogas');
  Route::any('report-medium-below10kw-biogas', 'ReportsSNAController@reportMediumBelow10kwBiogas');
  Route::any('report-medium-above10w-biogas', 'ReportsSNAController@reportMediumAbove10kwBiogas');
  Route::any('previewSmallBiogasReportSNA', 'ReportsSNAController@previewSmallBiogasReportSNA');
  Route::any('reportSmallBiogasPdf/{id}', 'ReportsSNAController@reportSmallBiogasPdf');
  Route::POST('reportSendToMNRESmallBiogas', 'ReportsSNAController@reportSendToMNRESmallBiogas');
  Route::any('previewMediumBelowReportSNA', 'ReportsSNAController@previewMediumBelowReportSNA');
  Route::any('reportMediumBelowPdf/{id}', 'ReportsSNAController@reportMediumBelowPdf');
  Route::POST('reportSendToMNREMediumBelowBiogas', 'ReportsSNAController@reportSendToMNREMediumBelowBiogas');
  Route::any('previewMediumAboveReportSNA', 'ReportsSNAController@previewMediumAboveReportSNA');
  Route::any('reportMediumAbovePdf/{id}', 'ReportsSNAController@reportMediumAbovePdf');
  Route::POST('reportSendToMNREMediumAboveBiogas', 'ReportsSNAController@reportSendToMNREMediumAboveBiogas');
  Route::get('download-file/{folder1}/{folder2}/{file}', 'ReportsSNAController@downloadFile');
  Route::get('installer-assign-detail/{type}/{applicationId}', 'ReportsSNAController@installerAssignDetail');
  Route::POST('getInstallerDetail', 'ReportsSNAController@getInstallerDetail');
  Route::POST('assign-installer-small-biogas', 'ReportsSNAController@assignInstallerSmallBiogas');
  Route::POST('assign-installer-biogas', 'ReportsSNAController@assignInstallerBiogas');
  Route::any('track-application-small/{id}', 'TrackApplicationController@trackApplicationSmall');
  Route::any('track-application-medium-upto10kw/{id}', 'TrackApplicationController@trackApplicationMediumUpto10kw');
  Route::any('track-application-medium-above10kw/{id} ', 'TrackApplicationController@trackApplicationMediumAbove10kw');
  Route::any('small-biogas-status-application/{type}', 'MainController@smallBiogasStatusApplication');
  Route::any('medium-upto10KW-biogas-status-application/{type}', 'MainController@mediumUpto10KWBiogasStatusApplication');
  Route::any('medium-above10KW-biogas-status-application/{type}', 'MainController@mediumAbove10KWBiogasStatusApplication');
  Route::any('beneficiary-list', 'MainController@beneficiaryList');
  Route::any('view-small-biogas-old-list', 'MainController@viewSmallBiogasOldList');
  Route::any('viewPopupSmallBiogasList', 'MainController@viewPopupSmallBiogasList');
  Route::any('viewPopupMediumBiogasUpto10List', 'MainController@viewPopupMediumBiogasUpto10List');
  Route::any('viewPopupMediumBiogasAbove10List', 'MainController@viewPopupMediumBiogasAbove10List');
  Route::any('view-small-biogas-list', 'MainController@viewSmallBiogasList');
  Route::any('view-small-biogas-old-list', 'MainController@viewSmallBiogasOldList');
  Route::any('view-medium-biogas-upto10kw-list', 'MainController@viewMediumBiogasUpto10kwList');
  Route::any('view-medium-biogas-above10kw-list', 'MainController@viewMediumBiogasAbove10kwList');
  Route::any('change-status', 'MainController@changeStatus');

  // Route::any('monthly-report-small-biogas-plant', 'ReportsSNAController@monthlyReportSmallBiogasPlant');
  Route::any('monthly-report-small-biogas-plant', 'ReportsSNAController@monthlyReportSmallBiogas');
  Route::any('add-monthly-report-small-biogas-plant', 'ReportsSNAController@addMonthlyReportSmallBiogas');
  Route::any('create-monthly-report-small-biogas-plant', 'ReportsSNAController@createMonthlyReportSmallBiogas');
  Route::get('ajax-monthly-report-small-biogas-plant-download', 'ReportsSNAController@ajaxMonthlyReportSmallBiogasDownload');
  Route::any('monthly-report-small-biogas-plant-list', 'ReportsSNAController@monthlyReportSmallBiogasList');
  Route::any('monthly-report-small-biogas-plant-list/{id}/edit', 'ReportsSNAController@editMonthlyReportSmallBiogasList');
  Route::any('monthly-report-small-biogas-plant-list/{id}/view', 'ReportsSNAController@viewMonthlyReportSmallBiogasList');
  Route::any('ajax-monthly-report-small-biogas-plant', 'ReportsSNAController@ajaxMonthlyReportSmallBiogas');
  Route::any('ajax-monthly-report-small-biogas-plant-save', 'ReportsSNAController@ajaxMonthlyReportSmallBiogasSave');
  Route::get('monthly-report-small-biogas-plant-list/{id}/view/downloadPDF', 'ReportsSNAController@downloadPDF');
  Route::any('monthly-report-small-biogas-plant-list/add', 'ReportsSNAController@addMonthlyReportSmallBiogasList');
  Route::any('not-authorized', 'MainController@notAuthorized');
  Route::any('ajaxInstallerListDistrictWise', 'MainController@ajaxInstallerListDistrictWise');
  Route::any('assignInspectorSmallBiogas', 'MainController@assignInspectorSmallBiogas');
  Route::post('ajax-complain-detail', 'MainController@complainDetail');
  Route::get('notification-list', 'MainController@notificationList');
  Route::any('dbt', 'DbtSnaController@index');
  Route::match(['get', 'post'], 'create-dbt', 'DbtSnaController@create');
  Route::match(['get', 'post'], 'save-dbt', 'DbtSnaController@store');
  Route::get('dbt/{id}/edit', 'DbtSnaController@dbtEdit');
  Route::get('dbt/{id}/view', 'DbtSnaController@dbtView');
  Route::any('verifyBySna', 'MainController@verifyBySna');
  Route::any('subsidyBySna', 'MainController@subsidyBySna');
  Route::get('report', 'MainController@reportSNAList');
  Route::any('get-district-dbt', 'DbtSnaController@getDistrictByStateDBT');

  Route::any('getSIAApplicationActiondata', 'ReportsSNAController@getApplicationActiondata');
  Route::get('downloadApplicationActiondata', 'ReportsSNAController@downloadApplicationActiondata');

  // Route to show all notifications
  Route::get('/notifications', [NotificationController::class, 'showAll'])->name('notifications.all');
  Route::get('/notifications/unreadNotification', [NotificationController::class, 'unreadNotification'])->name('notifications.unreadNotification');
  Route::get('/notifications/{id}', [NotificationController::class, 'show'])->name('notifications.show');
});
// BENEFICIARY Routes
Route::group(['prefix' => 'beneficiary', 'as' => 'beneficiary.', 'namespace' => 'Backend\Beneficiary', 'middleware' => 'auth:beneficiary'], function () {
  Route::get('/', 'MainController@index')->name('dashboard');
  Route::match(['post', 'get'], '/smallBiogasPlants', 'MainController@smallBiogasPlants');
  Route::match(['post', 'get'], '/mediumBiogasPlants', 'MainController@mediumBiogasPlantsBelow10KW');
  Route::match(['post', 'get'], '/mediumBiogasPlantsAbove10KW', 'MainController@mediumBiogasPlantsAbove10KW');
  Route::get('preview-docs/{folder}/{file}', 'MainController@previewDocs');
  Route::post('/feedbackForm', 'MainController@feedbackForm');
  //sanjeev work start
  Route::match(['get', 'post'], '/edit-profile', 'MainController@editProfile');
  // Route::get('/priview-SBP', 'MainController@SBPPreview');
  Route::get('download-file/{folder1}/{folder2}/{file}', 'MainController@downloadFile');
  Route::post('installerDetail', 'MainController@installerDetail');
  Route::any('updateSmallBiogasPlants/{id}', 'MainController@updateSmallBiogasPlants');
  Route::any('updateMediumBiogasPlants/{id}', 'MainController@updateMediumBiogasPlants');
  Route::any('updateMediumBiogasPlantsAbove10KW/{id}', 'MainController@updateMediumBiogasPlantsAbove10KW');
  Route::any('track-application-small', 'TrackApplicationController@trackApplicationSmall');
  Route::any('track-application-medium-upto10kw', 'TrackApplicationController@trackApplicationMediumUpto10kw');
  Route::any('track-application-medium-above10kw', 'TrackApplicationController@trackApplicationMediumAbove10kw');
  Route::any('bank-detail', 'MainController@bankDetail');
  Route::any('complaint-list', 'ComplaintController@complaintList');
  Route::any('create-complain', 'ComplaintController@complainCreate');
  Route::post('ajax-complain-detail', 'ComplaintController@complainDetail');

   // Route to show all notifications
   Route::get('/notifications', [NotificationController::class, 'showAll'])->name('notifications.all');
   Route::get('/notifications/unreadNotification', [NotificationController::class, 'unreadNotification'])->name('notifications.unreadNotification');
   Route::get('/notifications/{id}', [NotificationController::class, 'show'])->name('notifications.show');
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

  Route::get('verify-otp/{number}/{otp}', 'BeneficiaryRegisterController@verifyOTP');
  Route::get('login-otp/{number}', 'BeneficiaryRegisterController@loginOtp');
  Route::get('user-verify-otp/{number}/{otp}', 'BeneficiaryRegisterController@userOTPVerified');
  Route::get('clear-text-password', 'AjaxController@cleanTextPassword');
});
Route::get('send-otp', 'BeneficiaryRegisterController@sendOTP');
Route::get('/district/{stateId}', 'AjaxController@getDistrictsByState');
/************************testing*******************/
Route::match(['post', 'get'], 'reset-user-password', 'ResetPassController@sendOtpToUser')->name('reset.password');
Route::match(['post', 'get'], 'verify-otp', 'ResetPassController@checkOtp');
Route::match(['post', 'get'], 'change-password', 'ResetPassController@updatePassword');
Route::match(['post', 'get'], 'developerData', 'ResetPassController@developerData');
Route::get('developerData/Edit/{id}', 'ResetPassController@developerData');
/***********************New Registration************************ */
Route::match(['post', 'get'], 'user-registration', 'BeneficiaryRegisterController@userRegistration');
Route::match(['post', 'get'], 'beneficiary-registration', 'BeneficiaryRegisterController@beneficiaryRegistration');
Route::match(['post', 'get'], 'log-in', 'BeneficiaryRegisterController@UserLogIn');
Route::match(['post', 'get'], 'beneficiary-login', 'BeneficiaryRegisterController@beneficiaryLogin');
Route::match(['post', 'get'], 'sna-login', 'HomeController@SNALogIn');
Route::match(['post', 'get'], 'installer-login', 'InstallerController@installerLogIn');
Route::match(['post', 'get'], 'inspector-login', 'InspectorController@inspectorLogIn');
Route::any('testData', 'ResetPassController@consumerTestData');
Route::get('/cache-clear', function () {
  Artisan::call('cache:clear');
  Artisan::call('route:cache');
  Artisan::call('config:cache');
  Artisan::call('view:clear');
  Artisan::call('optimize:clear');
  dd("cache clear All");
});

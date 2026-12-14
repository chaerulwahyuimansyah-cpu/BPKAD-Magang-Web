<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\ApplicantController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PeriodController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SelectionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/informasi', [PublicController::class, 'information'])->name('information');
Route::get('/kuota', [PublicController::class, 'quota'])->name('quota');
Route::get('/dokumentasi', [PublicController::class, 'documentation'])->name('documentation');
Route::get('/sop-magang', [PublicController::class, 'sop'])->name('sop');
Route::get('/kata-anak-magang', [PublicController::class, 'stories'])->name('stories');
Route::get('/sertifikat', [PublicController::class, 'certificates'])->name('certificates');
Route::get('/sertifikat/{certificate}/unduh', [PublicController::class, 'downloadCertificate'])->name('certificates.download');
Route::get('/dokumentasi/{filename}/unduh', [PublicController::class, 'downloadPhoto'])->name('documentation.download');
Route::get('/sop-magang/unduh', [PublicController::class, 'downloadSop'])->name('sop.download');

Route::get('/pendaftaran', [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/pendaftaran', [RegistrationController::class, 'store'])
    ->middleware('throttle:registration')
    ->name('registration.store');
Route::get('/pendaftaran/berhasil', [RegistrationController::class, 'success'])->name('registration.success');
Route::get('/cek-pendaftaran', [RegistrationController::class, 'checkForm'])->name('registration.check');
Route::post('/cek-pendaftaran', [RegistrationController::class, 'checkStatus'])
    ->middleware('throttle:6,1')
    ->name('registration.check.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [LoginController::class, 'showLogin'])->name('login');
        Route::post('login', [LoginController::class, 'login'])
            ->middleware('throttle:6,1')
            ->name('login.attempt');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('applicants/{applicant}/document', [ApplicantController::class, 'downloadDocument'])
            ->name('applicants.document');
        Route::post('applicants/{applicant}/verify-document', [ApplicantController::class, 'verifyDocument'])
            ->name('applicants.verify-document');
        Route::post('applicants/{applicant}/accept', [ApplicantController::class, 'accept'])
            ->name('applicants.accept');
        Route::post('applicants/{applicant}/reject', [ApplicantController::class, 'reject'])
            ->name('applicants.reject');
        Route::post('applicants/{applicant}/complete', [ApplicantController::class, 'complete'])
            ->name('applicants.complete');
        Route::post('applicants/{applicant}/request-revision', [ApplicantController::class, 'requestRevision'])
            ->name('applicants.request-revision');
        Route::resource('applicants', ApplicantController::class);

        Route::get('selection', [SelectionController::class, 'index'])->name('selection.index');

        Route::get('documents', [DocumentController::class, 'index'])->name('documents.index');
        Route::get('documents/{applicant}/preview', [DocumentController::class, 'preview'])->name('documents.preview');

        Route::get('activities', [ActivityLogController::class, 'index'])->name('activities.index');

        Route::get('media', [MediaController::class, 'index'])->name('media.index');
        Route::post('media', [MediaController::class, 'store'])->name('media.store');
        Route::delete('media/{filename}', [MediaController::class, 'destroy'])->name('media.destroy');

        Route::post('sop', [DocumentController::class, 'uploadSop'])->name('sop.upload');
        Route::get('certificates', [CertificateController::class, 'index'])->name('certificates.index');
        Route::post('certificates', [CertificateController::class, 'store'])->name('certificates.store');
        Route::delete('certificates/{certificate}', [CertificateController::class, 'destroy'])->name('certificates.destroy');

        Route::resource('stories', \App\Http\Controllers\Admin\StoryController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::get('contents', [ContentController::class, 'index'])->name('contents.index');
        Route::put('contents', [ContentController::class, 'update'])->name('contents.update');

        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings/institution', [SettingController::class, 'updateInstitution'])->name('settings.institution');
        Route::put('settings/account', [SettingController::class, 'updateAccount'])->name('settings.account');

        Route::resource('periods', PeriodController::class)->except(['show']);

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
        Route::get('reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
        Route::get('reports/print', [ReportController::class, 'print'])->name('reports.print');
    });
});

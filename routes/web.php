<?php

use App\Http\Controllers\CDC\SiteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\DailyLogController;
use App\Http\Controllers\Student\SiteBrowseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CDC routes
    Route::middleware('cdc')->prefix('cdc')->name('cdc.')->group(function () {
        Route::resource('sites', SiteController::class);
        Route::resource('applications', \App\Http\Controllers\CDC\ApplicationsController::class)->only(['index', 'show', 'update']);
        Route::resource('requirements', \App\Http\Controllers\CDC\RequirementsController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::post('requirements/{requirement}/students/{student}', [\App\Http\Controllers\CDC\RequirementsController::class, 'updateStudent'])->name('requirements.update-student');
        Route::patch('dtr-uploads/{dtr_upload}/verify', [\App\Http\Controllers\CDC\DtrUploadsController::class, 'verify'])->name('dtr_uploads.verify');
        Route::get('dtr-uploads', [\App\Http\Controllers\CDC\DtrUploadsController::class, 'index'])->name('dtr_uploads.index');
        Route::resource('announcements', \App\Http\Controllers\CDC\AnnouncementsController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('concerns', \App\Http\Controllers\CDC\ConcernsController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('reports', \App\Http\Controllers\CDC\ReportsController::class)->only(['index']);
        Route::get('reports/export-csv', [\App\Http\Controllers\CDC\ReportsController::class, 'exportCsv'])->name('reports.export_csv');
    });

    // Student routes
    Route::middleware('student')->prefix('student')->name('student.')->group(function () {
        Route::get('sites', [SiteBrowseController::class, 'index'])->name('sites.index');
        Route::get('sites/{site}', [SiteBrowseController::class, 'show'])->name('sites.show');
        Route::post('sites/{site}/rate', [\App\Http\Controllers\Student\SiteRatingController::class, 'store'])->name('sites.rate');
        Route::get('daily-logs', [DailyLogController::class, 'index'])->name('daily_logs.index');
        Route::post('daily-logs', [DailyLogController::class, 'store'])->name('daily_logs.store');
        Route::put('daily-logs/{daily_log}', [DailyLogController::class, 'update'])->name('daily_logs.update');
        Route::delete('daily-logs/{daily_log}', [DailyLogController::class, 'destroy'])->name('daily_logs.destroy');

        Route::get('applications', [\App\Http\Controllers\Student\ApplicationController::class, 'index'])->name('applications.index');
        Route::post('applications', [\App\Http\Controllers\Student\ApplicationController::class, 'store'])->name('applications.store');
        Route::get('placement', [\App\Http\Controllers\Student\PlacementController::class, 'show'])->name('placement.show');
        Route::get('requirements', [\App\Http\Controllers\Student\RequirementsController::class, 'index'])->name('requirements.index');
        Route::post('requirements/{requirement}', [\App\Http\Controllers\Student\RequirementsController::class, 'store'])->name('requirements.store');
        Route::get('dtr-uploads', [\App\Http\Controllers\Student\DtrUploadController::class, 'index'])->name('dtr_uploads.index');
        Route::post('dtr-uploads', [\App\Http\Controllers\Student\DtrUploadController::class, 'store'])->name('dtr_uploads.store');

        Route::get('weekly-summary', [\App\Http\Controllers\Student\WeeklySummaryController::class, 'index'])->name('weekly_summary.index');
        Route::get('report-builder', [\App\Http\Controllers\Student\ReportBuilderController::class, 'index'])->name('report_builder.index');

        Route::resource('concerns', \App\Http\Controllers\Student\ConcernsController::class)->only(['index', 'create', 'store', 'show']);
    });
});

require __DIR__.'/auth.php';

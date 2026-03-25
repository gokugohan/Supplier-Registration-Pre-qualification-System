<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ApplicationSectionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TenderController;
use Illuminate\Support\Facades\Route;

// ── Public ────────────────────────────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('tenders.index');
});

Route::get('/tenders', [TenderController::class, 'index'])->name('tenders.index');
Route::get('/tenders/{tender}', [TenderController::class, 'show'])->name('tenders.show');

// ── Auth (Breeze) ─────────────────────────────────────────────────────────────
require __DIR__.'/auth.php';

// ── Authenticated ─────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Breeze profile (keep for password change)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── Supplier Company Profile ───────────────────────────────────────────────
    Route::get('/supplier/profile', [SupplierController::class, 'profile'])->name('supplier.profile');
    Route::put('/supplier/profile', [SupplierController::class, 'updateProfile'])->name('supplier.profile.update');

    // ── Applications ─────────────────────────────────────────────────────────
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/tenders/{tender}/apply', [ApplicationController::class, 'create'])->name('applications.create');
    Route::post('/tenders/{tender}/apply', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::post('/applications/{application}/submit', [ApplicationController::class, 'submit'])->name('applications.submit');

    // ── Application Sections (7-step wizard) ─────────────────────────────────
    Route::get('/applications/{application}/sections/{section}', [ApplicationSectionController::class, 'show'])
        ->name('applications.sections.show');
    Route::put('/applications/{application}/sections/{section}', [ApplicationSectionController::class, 'update'])
        ->name('applications.sections.update');

    // ── Document Upload (supplier) ────────────────────────────────────────────
    Route::post('/applications/{application}/documents', [DocumentController::class, 'store'])
        ->name('documents.store');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])
        ->name('documents.download');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])
        ->name('documents.destroy');

    // ── Officer: Tender Management ────────────────────────────────────────────
    Route::middleware('can:manage-tenders')->group(function () {
        Route::get('/admin/tenders', [TenderController::class, 'adminIndex'])->name('tenders.admin');
        Route::get('/admin/tenders/create', [TenderController::class, 'create'])->name('tenders.create');
        Route::post('/admin/tenders', [TenderController::class, 'store'])->name('tenders.store');
        Route::get('/admin/tenders/{tender}/edit', [TenderController::class, 'edit'])->name('tenders.edit');
        Route::put('/admin/tenders/{tender}', [TenderController::class, 'update'])->name('tenders.update');
        Route::delete('/admin/tenders/{tender}', [TenderController::class, 'destroy'])->name('tenders.destroy');
        Route::post('/admin/tenders/{tender}/publish', [TenderController::class, 'publish'])->name('tenders.publish');
        Route::post('/admin/tenders/{tender}/close', [TenderController::class, 'close'])->name('tenders.close');

        // Document verification
        Route::post('/documents/{document}/verify', [DocumentController::class, 'verify'])->name('documents.verify');

        // Application status management
        Route::put('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])
            ->name('applications.status');

        // Suppliers management
        Route::get('/admin/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
        Route::get('/admin/suppliers/{supplier}', [SupplierController::class, 'show'])->name('suppliers.show');
        Route::put('/admin/suppliers/{supplier}/status', [SupplierController::class, 'updateStatus'])
            ->name('suppliers.status');

        // Reports
        Route::get('/reports/tender/{tender}', [ReportController::class, 'tenderSummary'])->name('reports.tender');
        Route::get('/reports/tender/{tender}/export', [ReportController::class, 'exportPdf'])->name('reports.tender.export');
        Route::get('/reports/supplier/{supplier}', [ReportController::class, 'supplierHistory'])->name('reports.supplier');

        // Evaluation summary
        Route::get('/applications/{application}/evaluation-summary', [EvaluationController::class, 'summary'])
            ->name('evaluations.summary');
    });

    // ── Evaluator: Scoring ────────────────────────────────────────────────────
    Route::middleware('can:evaluate')->group(function () {
        Route::get('/applications/{application}/evaluate', [EvaluationController::class, 'index'])
            ->name('evaluations.index');
        Route::post('/applications/{application}/evaluate', [EvaluationController::class, 'store'])
            ->name('evaluations.store');
        Route::post('/applications/{application}/evaluate/submit', [EvaluationController::class, 'submit'])
            ->name('evaluations.submit');
    });

    // ── Admin: Final Approval ─────────────────────────────────────────────────
    Route::middleware('can:approve-applications')->group(function () {
        Route::post('/applications/{application}/approve', [ApplicationController::class, 'approve'])
            ->name('applications.approve');
        Route::get('/reports/audit-log', [ReportController::class, 'auditLog'])->name('reports.audit');
    });
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentRoutingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\DocumentTemplateController;

/*
|--------------------------------------------------------------------------
| Web Routes — EADMS RPITSSVR
|--------------------------------------------------------------------------
| RBAC Enforcement Strategy (3-layer: route → controller → view):
|   admin      — full access (users, departments, categories, settings, audit)
|   director   — approve/reject docs, view audit/reports; NO user/dept management
|   head_dept  — manage own dept docs (create/edit/delete/approve); view reports
|   admin_staff— create/upload docs, archive, view reports; NO user delete or settings
|   staff      — create/upload/view own docs; read-only profile; no admin routes
*/

// ─── Auth Routes (guests only) ───────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ─── Root redirect ─────────────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ─── Language Switcher Route ───────────────────────────────────────────
Route::get('/lang/{locale}', [LanguageController::class, 'switchLang'])->name('lang.switch');

// ═══════════════════════════════════════════════════════════════════════
// AUTHENTICATED ROUTES
// ═══════════════════════════════════════════════════════════════════════
Route::middleware('auth')->group(function () {

    // ── Dashboard (all authenticated roles) ──────────────────────────
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Documents – base CRUD (role guards enforced inside controller) ──
    Route::resource('documents', DocumentController::class);

    // ── Document Workflow / Routing Actions ──────────────────────────
    Route::prefix('documents/{document}')->name('documents.')->group(function () {
        // Forward: any authenticated user may forward documents
        Route::post('forward', [DocumentRoutingController::class, 'forward'])->name('forward');

        // Approve / Reject / Return: director + admin + head_dept (enforced in controller)
        Route::post('approve', [DocumentRoutingController::class, 'approve'])->name('approve');
        Route::post('reject',  [DocumentRoutingController::class, 'reject'])->name('reject');
        Route::post('return',  [DocumentRoutingController::class, 'returnForRevision'])->name('return');

        // Comment: any authenticated user
        Route::post('comment', [DocumentRoutingController::class, 'comment'])->name('comment');

        // Archive: admin + admin_staff (enforced in controller)
        Route::post('archive', [DocumentRoutingController::class, 'archive'])->name('archive');
    });

    // ── Staff / HR Profiles (all authenticated) ───────────────────────
    Route::resource('profiles', \App\Http\Controllers\ProfileController::class);

    // ── Document Templates Download (all authenticated) ──────────
    Route::get('/document-templates/{id}/download', [DocumentTemplateController::class, 'download'])->name('document-templates.download');

    // ── Personal Settings (all authenticated — password, preferences) ──
    Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/password', [\App\Http\Controllers\SettingController::class, 'updatePassword'])->name('settings.password');
    Route::post('/settings/preferences', [\App\Http\Controllers\SettingController::class, 'updatePreferences'])->name('settings.preferences');

    // ════════════════════════════════════════════════════════════════
    // REPORTS — admin, director, head_dept, admin_staff
    // ════════════════════════════════════════════════════════════════
    Route::middleware('role:admin,director,head_dept,admin_staff')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    // ════════════════════════════════════════════════════════════════
    // AUDIT LOGS — admin, director only
    // ════════════════════════════════════════════════════════════════
    Route::middleware('role:admin,director')->group(function () {
        Route::get('/audit', [AuditLogController::class, 'index'])->name('audit.index');
    });

    // ════════════════════════════════════════════════════════════════
    // ADMIN-ONLY ROUTES — user management, categories, departments
    // ════════════════════════════════════════════════════════════════
    Route::middleware('role:admin')->group(function () {
        Route::resource('users',       UserController::class);
        Route::resource('categories',  \App\Http\Controllers\CategoryController::class);
        Route::resource('departments', \App\Http\Controllers\DepartmentController::class);
        Route::resource('document-templates', DocumentTemplateController::class);
    });
});
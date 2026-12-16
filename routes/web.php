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
use App\Http\Controllers\NotificationController;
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
    Route::get('/login/otp', [AuthController::class, 'showOtpForm'])->name('login.otp.show');
    Route::post('/login/otp', [AuthController::class, 'verifyOtp'])->name('login.otp.verify');
    Route::post('/login/otp/resend', [AuthController::class, 'resendOtp'])->name('login.otp.resend');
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

    // ── Notifications ────────────────────────────────────────────────
    Route::get('/notifications/{id}/read', [NotificationController::class, 'readAndRedirect'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');

    // ── Documents – base CRUD (role & policy guards enforced inside controller) ──
    Route::get('documents/my-department', [DocumentController::class, 'myDepartment'])->name('documents.my-department');
    Route::get('documents/confidential', [DocumentController::class, 'confidential'])->name('documents.confidential');
    Route::get('documents/export', [DocumentController::class, 'export'])->name('documents.export');
    Route::get('documents/{document}/files/{file}/download', [DocumentController::class, 'downloadFile'])->name('documents.files.download');
    Route::get('documents/{document}/files/{file}/preview', [DocumentController::class, 'previewFile'])->name('documents.files.preview');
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
    Route::get('profiles/export', [\App\Http\Controllers\ProfileController::class, 'export'])->name('profiles.export');
    Route::get('profiles/import-template', [\App\Http\Controllers\ProfileController::class, 'downloadTemplate'])->name('profiles.import-template');
    Route::post('profiles/import', [\App\Http\Controllers\ProfileController::class, 'import'])->name('profiles.import');
    Route::post('profiles/{id}/clear-fields', [\App\Http\Controllers\ProfileController::class, 'clearFields'])->name('profiles.clear-fields');
    Route::post('profiles/{id}/documents', [\App\Http\Controllers\ProfileController::class, 'storeDocuments'])->name('profiles.documents.store');
    Route::post('profiles/{id}/documents/{docId}/extract', [\App\Http\Controllers\ProfileController::class, 'extractFromDocument'])->name('profiles.documents.extract');
    Route::get('profiles/{id}/cv/preview', [\App\Http\Controllers\ProfileController::class, 'previewCv'])->name('profiles.cv.preview');
    Route::get('profiles/{id}/cv/download', [\App\Http\Controllers\ProfileController::class, 'downloadCv'])->name('profiles.cv.download');
    Route::get('profiles/{id}/documents/{docId}/preview', [\App\Http\Controllers\ProfileController::class, 'previewDocument'])->name('profiles.documents.preview');
    Route::get('profiles/{id}/documents/{docId}/download', [\App\Http\Controllers\ProfileController::class, 'downloadDocument'])->name('profiles.documents.download');
    Route::delete('profiles/{id}/documents/{docId}', [\App\Http\Controllers\ProfileController::class, 'destroyDocument'])->name('profiles.documents.destroy');
    Route::resource('profiles', \App\Http\Controllers\ProfileController::class);

    // ── Document Templates Download & Studio (all authenticated) ─────
    Route::prefix('document-templates/studio')->name('document-templates.studio.')->group(function () {
        Route::get('/introduction-letter', [\App\Http\Controllers\DocumentStudioController::class, 'introductionLetter'])
            ->name('introduction-letter');
        Route::post('/introduction-letter/export-docx', [\App\Http\Controllers\DocumentStudioController::class, 'exportDocx'])
            ->name('introduction-letter.export-docx');
        Route::post('/introduction-letter/save-to-eadms', [\App\Http\Controllers\DocumentStudioController::class, 'saveToEadms'])
            ->name('introduction-letter.save-to-eadms');

        Route::get('/invitation-letter', [\App\Http\Controllers\DocumentStudioController::class, 'invitationLetter'])
            ->name('invitation-letter');
        Route::post('/invitation-letter/export-docx', [\App\Http\Controllers\DocumentStudioController::class, 'exportInvitationDocx'])
            ->name('invitation-letter.export-docx');
        Route::post('/invitation-letter/save-to-eadms', [\App\Http\Controllers\DocumentStudioController::class, 'saveInvitationToEadms'])
            ->name('invitation-letter.save-to-eadms');

        Route::get('/agenda', [\App\Http\Controllers\DocumentStudioController::class, 'agenda'])
            ->name('agenda');
        Route::post('/agenda/export-docx', [\App\Http\Controllers\DocumentStudioController::class, 'exportAgendaDocx'])
            ->name('agenda.export-docx');
        Route::post('/agenda/save-to-eadms', [\App\Http\Controllers\DocumentStudioController::class, 'saveAgendaToEadms'])
            ->name('agenda.save-to-eadms');

        Route::get('/request-letter', [\App\Http\Controllers\DocumentStudioController::class, 'requestLetter'])
            ->name('request-letter');
        Route::post('/request-letter/export-docx', [\App\Http\Controllers\DocumentStudioController::class, 'exportRequestDocx'])
            ->name('request-letter.export-docx');
        Route::post('/request-letter/save-to-eadms', [\App\Http\Controllers\DocumentStudioController::class, 'saveRequestToEadms'])
            ->name('request-letter.save-to-eadms');

        Route::get('/notification-letter', [\App\Http\Controllers\DocumentStudioController::class, 'notificationLetter'])
            ->name('notification-letter');
        Route::post('/notification-letter/export-docx', [\App\Http\Controllers\DocumentStudioController::class, 'exportNotificationDocx'])
            ->name('notification-letter.export-docx');
        Route::post('/notification-letter/save-to-eadms', [\App\Http\Controllers\DocumentStudioController::class, 'saveNotificationToEadms'])
            ->name('notification-letter.save-to-eadms');

        Route::get('/directive-letter', [\App\Http\Controllers\DocumentStudioController::class, 'directiveLetter'])
            ->name('directive-letter');
        Route::post('/directive-letter/export-docx', [\App\Http\Controllers\DocumentStudioController::class, 'exportDirectiveDocx'])
            ->name('directive-letter.export-docx');
        Route::post('/directive-letter/save-to-eadms', [\App\Http\Controllers\DocumentStudioController::class, 'saveDirectiveToEadms'])
            ->name('directive-letter.save-to-eadms');

        Route::get('/mission-order', [\App\Http\Controllers\DocumentStudioController::class, 'missionOrder'])
            ->name('mission-order');
        Route::post('/mission-order/export-docx', [\App\Http\Controllers\DocumentStudioController::class, 'exportMissionDocx'])
            ->name('mission-order.export-docx');
        Route::post('/mission-order/save-to-eadms', [\App\Http\Controllers\DocumentStudioController::class, 'saveMissionToEadms'])
            ->name('mission-order.save-to-eadms');

        Route::get('/certificate-letter', [\App\Http\Controllers\DocumentStudioController::class, 'certificateLetter'])
            ->name('certificate-letter');
        Route::post('/certificate-letter/export-docx', [\App\Http\Controllers\DocumentStudioController::class, 'exportCertificateDocx'])
            ->name('certificate-letter.export-docx');
        Route::post('/certificate-letter/save-to-eadms', [\App\Http\Controllers\DocumentStudioController::class, 'saveCertificateToEadms'])
            ->name('certificate-letter.save-to-eadms');

        Route::get('/delegation-letter', [\App\Http\Controllers\DocumentStudioController::class, 'delegationLetter'])
            ->name('delegation-letter');
        Route::post('/delegation-letter/export-docx', [\App\Http\Controllers\DocumentStudioController::class, 'exportDelegationDocx'])
            ->name('delegation-letter.export-docx');
        Route::post('/delegation-letter/save-to-eadms', [\App\Http\Controllers\DocumentStudioController::class, 'saveDelegationToEadms'])
            ->name('delegation-letter.save-to-eadms');

        Route::get('/official-request-letter', [\App\Http\Controllers\DocumentStudioController::class, 'officialRequestLetter'])
            ->name('official-request-letter');
        Route::post('/official-request-letter/export-docx', [\App\Http\Controllers\DocumentStudioController::class, 'exportOfficialRequestDocx'])
            ->name('official-request-letter.export-docx');
        Route::post('/official-request-letter/save-to-eadms', [\App\Http\Controllers\DocumentStudioController::class, 'saveOfficialRequestToEadms'])
            ->name('official-request-letter.save-to-eadms');
    });
    Route::get('/document-templates/{id}/download', [DocumentTemplateController::class, 'download'])->name('document-templates.download');

    // ── Personal Settings (all authenticated — password, preferences) ──
    Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/password', [\App\Http\Controllers\SettingController::class, 'updatePassword'])->name('settings.password');
    Route::post('/settings/security', [\App\Http\Controllers\SettingController::class, 'updateSecuritySettings'])->name('settings.security');
    Route::post('/settings/login-background', [\App\Http\Controllers\SettingController::class, 'updateLoginBackground'])->name('settings.login-background');
    Route::post('/settings/login-background/reset', [\App\Http\Controllers\SettingController::class, 'resetLoginBackground'])->name('settings.login-background.reset');
    Route::post('/settings/preferences', [\App\Http\Controllers\SettingController::class, 'updatePreferences'])->name('settings.preferences');

    // ════════════════════════════════════════════════════════════════
    // REPORTS — admin, director, deputy_director, head_dept, admin_staff
    // ════════════════════════════════════════════════════════════════
    Route::middleware('role:admin,director,deputy_director,head_dept,admin_staff')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    });

    // ════════════════════════════════════════════════════════════════
    // AUDIT LOGS — admin, director, deputy_director only (CSV export admin-only)
    // ════════════════════════════════════════════════════════════════
    Route::middleware('role:admin,director,deputy_director')->group(function () {
        Route::get('/audit', [AuditLogController::class, 'index'])->name('audit.index');
    });

    // ════════════════════════════════════════════════════════════════
    // ADMIN-ONLY ROUTES — user management, categories, departments
    // ════════════════════════════════════════════════════════════════
    Route::middleware('role:admin')->group(function () {
        Route::get('/audit/export',    [AuditLogController::class, 'export'])->name('audit.export');
        Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::resource('users',       UserController::class);
        Route::resource('categories',  \App\Http\Controllers\CategoryController::class);
        Route::resource('departments', \App\Http\Controllers\DepartmentController::class);
        Route::resource('document-templates', DocumentTemplateController::class);
    });
});
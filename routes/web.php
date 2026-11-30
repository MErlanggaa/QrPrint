<?php

use App\Http\Controllers\Admin\AdminBadgeController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEmailTemplateController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\AdminExportController;
use App\Http\Controllers\Admin\AdminFieldController;
use App\Http\Controllers\Admin\AdminParticipantController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\GateScannerController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Registration & E-Ticket Routes (Accessible by Everyone / Guests)
|--------------------------------------------------------------------------
*/
Route::get('/', [RegistrationController::class, 'index'])->name('home');
Route::get('/daftar/{slug}', [RegistrationController::class, 'showForm'])->name('public.register');
Route::post('/daftar/{slug}', [RegistrationController::class, 'store'])->name('public.register.store');
Route::get('/tiket/{slug}/{ticket_code}', [RegistrationController::class, 'showTicket'])->name('public.ticket');
Route::get('/cari-tiket', [RegistrationController::class, 'searchTicket'])->name('public.ticket.search');
Route::get('/absen-online/{slug}', [RegistrationController::class, 'showOnlineCheckin'])->name('public.online-checkin');
Route::post('/absen-online/{slug}', [RegistrationController::class, 'processOnlineCheckin'])->name('public.online-checkin.store');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Panitia Scanner & Print Routes (Protected by Auth - Must Login First)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/panitia/scan-venue', [GateScannerController::class, 'scanVenue'])->name('panitia.scan-venue');
    Route::post('/api/scan-venue', [GateScannerController::class, 'processScanVenue'])->name('api.scan-venue');
    Route::post('/api/claim-merchandise', [GateScannerController::class, 'claimMerchandise'])->name('api.claim-merchandise');
    Route::get('/panitia/print-label/{ticket_code}', [GateScannerController::class, 'printLabel'])->name('panitia.print-label');

    Route::get('/panitia/scan-absensi', [GateScannerController::class, 'scanAbsensi'])->name('panitia.scan-absensi');
    Route::post('/api/scan-absensi', [GateScannerController::class, 'processScanAbsensi'])->name('api.scan-absensi');

    Route::get('/panitia/qr-online', [GateScannerController::class, 'qrOnline'])->name('panitia.qr-online');
    Route::post('/panitia/qr-online/{event}/toggle', [GateScannerController::class, 'toggleOnlineCheckin'])->name('panitia.qr-online.toggle');
    Route::post('/panitia/qr-online/{event}/regenerate', [GateScannerController::class, 'regenerateOnlineToken'])->name('panitia.qr-online.regenerate');
});

/*
|--------------------------------------------------------------------------
| Admin Management Panel (Protected by Auth)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Events Management
    Route::resource('events', AdminEventController::class);

    // Dynamic Form Builder
    Route::get('/events/{event}/fields', [AdminFieldController::class, 'index'])->name('events.fields.index');
    Route::post('/events/{event}/fields', [AdminFieldController::class, 'store'])->name('events.fields.store');
    Route::delete('/events/{event}/fields/{field}', [AdminFieldController::class, 'destroy'])->name('events.fields.destroy');

    // Badge & Thermal Printer Designer
    Route::get('/events/{event}/badge-designer', [AdminBadgeController::class, 'showDesigner'])->name('events.badge.designer');
    Route::post('/events/{event}/badge-designer', [AdminBadgeController::class, 'saveConfig'])->name('events.badge.save');

    // Participants List, Excel Upload, Merchandise & Status Controls
    Route::get('/events/{event}/participants', [AdminParticipantController::class, 'index'])->name('events.participants.index');
    Route::post('/events/{event}/participants', [AdminParticipantController::class, 'store'])->name('events.participants.store');
    Route::put('/participants/{participant}', [AdminParticipantController::class, 'update'])->name('participants.update');
    Route::post('/events/{event}/upload-excel', [AdminParticipantController::class, 'uploadExcel'])->name('events.participants.upload-excel');
    Route::get('/events/{event}/template-excel', [AdminParticipantController::class, 'downloadTemplate'])->name('events.participants.template-excel');
    Route::post('/participants/{participant}/toggle-venue', [AdminParticipantController::class, 'toggleVenue'])->name('participants.toggle-venue');
    Route::post('/participants/{participant}/toggle-attendance', [AdminParticipantController::class, 'toggleAttendance'])->name('participants.toggle-attendance');
    Route::post('/participants/{participant}/toggle-merchandise', [AdminParticipantController::class, 'toggleMerchandise'])->name('participants.toggle-merchandise');
    Route::post('/participants/{participant}/toggle-merchandise-eligible', [AdminParticipantController::class, 'toggleMerchandiseEligible'])->name('participants.toggle-merchandise-eligible');
    Route::post('/participants/{participant}/resend-ticket', [AdminParticipantController::class, 'resendTicket'])->name('participants.resend-ticket');
    Route::delete('/participants/{participant}', [AdminParticipantController::class, 'destroy'])->name('participants.destroy');

    // 2-Sheet Excel Export
    Route::get('/events/{event}/export-excel', [AdminExportController::class, 'exportEvent'])->name('events.export-excel');

    // Email Template & SMTP Setup
    Route::get('/events/{event}/email-template', [AdminEmailTemplateController::class, 'edit'])->name('events.email.edit');
    Route::post('/events/{event}/email-template', [AdminEmailTemplateController::class, 'update'])->name('events.email.update');
    Route::post('/events/{event}/email-template/test', [AdminEmailTemplateController::class, 'sendTestMail'])->name('events.email.test');
});

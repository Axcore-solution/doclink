<?php

use App\Http\Controllers\AccountingController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\SignupController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoRequestController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\OrganizationSettingsController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PublicDoctorController;
use App\Http\Controllers\VerifyController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing'))->name('home');

// Sitemap: only the public marketing pages (the portal is never listed).
Route::get('/sitemap.xml', function () {
    $urls = ['/' => '1.0', '/signup' => '0.8', '/login' => '0.3'];
    $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
    foreach ($urls as $path => $prio) {
        $xml .= '  <url><loc>https://doclink.axcore.org'.($path === '/' ? '/' : $path).'</loc><priority>'.$prio.'</priority></url>'."\n";
    }

    return response($xml.'</urlset>'."\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

// Portal language switch: remembered in a cookie and saved on the signed-in clinic (so staff emails and exports follow it).
Route::get('/ui-language/{code}', function (string $code) {
    abort_unless(\Axcore\CoreSaas\Support\Locales::valid($code), 404);
    if ($org = auth()->user()?->organization) {
        $org->update(['locale' => $code]);
    }

    return back(fallback: '/')->withCookie(cookie('lang', $code, 60 * 24 * 365));
})->name('ui.lang');
Route::post('/demo-requests', [DemoRequestController::class, 'store'])->name('demo-requests.store')->middleware('throttle:10,1,demo');

// ---- Public (no login): doctor pages, booking, patient's own appointment page, calendar feeds, QR check ----
Route::get('/d/{slug}', [PublicDoctorController::class, 'show'])->name('doctor.public');
Route::get('/d/{slug}/slots', [PublicDoctorController::class, 'slots'])->name('doctor.slots')->middleware('throttle:60,1,slots');
Route::post('/d/{slug}/book', [PublicDoctorController::class, 'book'])->name('doctor.book')->middleware('throttle:12,1,book');
Route::get('/a/{token}', [PublicDoctorController::class, 'appointment'])->name('appointments.public');
Route::get('/a/{token}/calendar.ics', [PublicDoctorController::class, 'appointmentIcs'])->name('appointments.public.ics');
Route::post('/a/{token}/cancel', [PublicDoctorController::class, 'cancel'])->name('appointments.public.cancel')->middleware('throttle:10,1,cancel');
Route::get('/calendar/{token}.ics', [PublicDoctorController::class, 'feed'])->name('calendar.feed')->middleware('throttle:60,1,feed');
Route::get('/v/{token}', [VerifyController::class, 'show'])->name('verify')->middleware('throttle:60,1,verify');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1,login');
    Route::get('/signup', [SignupController::class, 'show'])->name('signup');
    Route::post('/signup', [SignupController::class, 'store'])->middleware(['throttle:5,1,signup-min', 'throttle:20,60,signup-hour']);
    Route::redirect('/register', '/signup');
    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->name('password.email')->middleware('throttle:5,1,forgot');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update')->middleware('throttle:10,1,reset');
});
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// Help & support: outside the subscription check, so an ended trial can still reach us.
Route::middleware(['auth', 'tenant', 'share.tenant'])->group(fn () => \Axcore\CoreSaas\Support\SupportRoutes::register());

Route::middleware(['auth', 'tenant', 'share.tenant', 'subscription.active'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'show'])->name('dashboard');

    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::whereNumber('appointment')->group(function () {
        Route::get('/appointments/{appointment}/check-in', [AppointmentController::class, 'checkInForm'])->name('appointments.checkin')->middleware('not.doctor');
        Route::post('/appointments/{appointment}/check-in', [AppointmentController::class, 'checkIn'])->name('appointments.checkin.store')->middleware('not.doctor');
        Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
        Route::post('/appointments/{appointment}/no-show', [AppointmentController::class, 'noShow'])->name('appointments.noshow');
    });

    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
    Route::whereNumber('patient')->group(function () {
        Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
        Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
        Route::put('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
        Route::get('/patients/{patient}/card', [PatientController::class, 'card'])->name('patients.card');
        Route::get('/patients/{patient}/card.pdf', [PatientController::class, 'cardPdf'])->name('patients.card.pdf');
        Route::post('/patients/{patient}/visits', [VisitController::class, 'store'])->name('visits.store');
    });

    Route::whereNumber('visit')->group(function () {
        Route::get('/visits/{visit}', [VisitController::class, 'edit'])->name('visits.edit');
        Route::put('/visits/{visit}', [VisitController::class, 'update'])->name('visits.update');
        Route::get('/visits/{visit}/prescription.pdf', [VisitController::class, 'prescription'])->name('visits.prescription');
        Route::post('/visits/{visit}/prescription/send', [VisitController::class, 'resend'])->name('visits.prescription.send');
    });
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show')->whereNumber('document');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy')->whereNumber('document');

    Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index')->middleware('not.doctor');
    Route::get('/doctors/create', [DoctorController::class, 'create'])->name('doctors.create');
    Route::post('/doctors', [DoctorController::class, 'store'])->name('doctors.store');
    Route::whereNumber('doctor')->group(function () {
        Route::get('/doctors/{doctor}/edit', [DoctorController::class, 'edit'])->name('doctors.edit');
        Route::put('/doctors/{doctor}', [DoctorController::class, 'update'])->name('doctors.update');
        Route::delete('/doctors/{doctor}', [DoctorController::class, 'destroy'])->name('doctors.destroy');
        Route::post('/doctors/{doctor}/login', [DoctorController::class, 'createLogin'])->name('doctors.login.create');
        Route::post('/doctors/{doctor}/login/reset', [DoctorController::class, 'resetLogin'])->name('doctors.login.reset');
    });

    Route::get('/invoices/{transaction}', [\App\Http\Controllers\InvoiceController::class, 'show'])->name('invoices.show')->whereNumber('transaction')->middleware('not.doctor');

    Route::get('/export/{dataset}', ExportController::class)->name('export')->whereIn('dataset', ExportController::DATASETS);

    Route::middleware('owner')->group(function () {
        Route::get('/accounting', [AccountingController::class, 'index'])->name('accounting.index');
        Route::post('/accounting/expenses', [AccountingController::class, 'storeExpense'])->name('accounting.expenses.store');
        Route::get('/accounting/report', [AccountingController::class, 'report'])->name('accounting.report');
        Route::get('/settings', [OrganizationSettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [OrganizationSettingsController::class, 'update'])->name('settings.update');
        Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
        Route::post('/billing/subscribe', [BillingController::class, 'subscribe'])->name('billing.subscribe');
        Route::post('/billing/cancel', [BillingController::class, 'cancel'])->name('billing.cancel');
        Route::get('/billing/paypal/return', [BillingController::class, 'returnFromPaypal'])->name('billing.paypal.return');
        Route::get('/billing/paypal/cancel', [BillingController::class, 'cancelFromPaypal'])->name('billing.paypal.cancel');
    });
});

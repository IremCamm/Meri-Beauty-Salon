<?php

use App\Http\Controllers\AccountingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminMessageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HesapController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('anasayfa');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/redirect', function () {
    $user = Auth::user();

    if ($user->role == 'admin') {
        return redirect('/admin/dashboard');
    } elseif ($user->role == 'staff') {
        return redirect('/staff/dashboard');
    } else {
        return redirect('/');
    }
})->middleware('auth');

Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard')->middleware('auth');
Route::get('/staff/dashboard', [StaffController::class, 'index'])->name('staff.dashboard')->middleware('auth');
Route::get('/hesabim', [UserController::class, 'index'])->name('user.account')->middleware('auth');

Route::get('/randevularim', [AppointmentController::class, 'index'])->name('randevularim');
Route::get('/hesap-bilgileri', [HesapController::class, 'index'])->name('hesap.bilgileri');
Route::get('/mesajlarim', [MessageController::class, 'index'])->name('messages.index');

Route::middleware(['auth'])->group(function () {
    Route::get('/contact', [ContactController::class, 'index'])->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
});

Route::get('/hizmetler', [ServiceController::class, 'index'])->name('hizmetler');

Route::get('/packages', [PackageController::class, 'index'])->name('packages');

Route::get('/randevu-hizmet-paket', [AppointmentController::class, 'showServicesAndPackages'])
    ->name('services.packages');

Route::middleware(['web'])->group(function () {
    Route::post('/randevu', [AppointmentController::class, 'store'])->name('appointment.store');
});

Route::middleware(['auth'])->get('/randevularim', [AppointmentController::class, 'myAppointments'])
    ->name('randevularim');

Route::get('/randevu', [AppointmentController::class, 'index'])->name('randevu.index');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/staff', [StaffController::class, 'index2'])->name('admin.staff');
    Route::get('/admin/staff/create', [StaffController::class, 'create'])->name('admin.staff.create');
    Route::post('/admin/staff/store', [StaffController::class, 'store'])->name('admin.staff.store');
    Route::delete('/admin/staff/{staff}', [StaffController::class, 'destroy'])->name('admin.staff.delete');
    Route::get('/admin/staff/{staff}/edit', [StaffController::class, 'edit'])->name('admin.staff.edit');
    Route::put('/admin/staff/{staff}', [StaffController::class, 'update'])->name('admin.staff.update');
    Route::get('/admin/staff/search', [StaffController::class, 'index2'])->name('admin.staff.search');

    Route::get('/admin/services', [ServiceController::class, 'index2'])->name('admin.services');
    Route::get('/admin/services/create', [ServiceController::class, 'create'])->name('admin.services.create');
    Route::post('/admin/services/store', [ServiceController::class, 'store'])->name('admin.services.store');
    Route::delete('/admin/services/{service}', [ServiceController::class, 'destroy'])->name('admin.services.delete');
    Route::get('/admin/services/{service}/edit', [ServiceController::class, 'edit'])->name('admin.services.edit');
    Route::put('/admin/services/{service}', [ServiceController::class, 'update'])->name('admin.services.update');

    Route::get('/admin/packages', [PackageController::class, 'index2'])->name('admin.packages');
    Route::get('/admin/packages/create', [PackageController::class, 'create'])->name('admin.packages.create');
    Route::post('/admin/packages/store', [PackageController::class, 'store'])->name('admin.packages.store');
    Route::delete('/admin/packages/{package}', [PackageController::class, 'destroy'])->name('admin.packages.delete');
    Route::get('/admin/packages/{package}/edit', [PackageController::class, 'edit'])->name('admin.packages.edit');
    Route::put('/admin/packages/{package}', [PackageController::class, 'update'])->name('admin.packages.update');


    Route::get('/admin/appointments', [AppointmentController::class, 'index2'])->name('admin.appointments');
    Route::put('/admin/appointments/{id}/status', [AppointmentController::class, 'updateStatus'])->name('admin.appointments.updateStatus');


    Route::get('/admin/messages', [AdminMessageController::class, 'index'])->name('admin.messages');
    Route::put('/admin/messages/{id}/reply', [AdminMessageController::class, 'reply'])->name('admin.messages.reply');

    Route::get('customers', [CustomerController::class, 'index'])->name('admin.customers');
    Route::get('customers/create', [CustomerController::class, 'create'])->name('admin.customers.create');
    Route::post('customers', [CustomerController::class, 'store'])->name('admin.customers.store');
    Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])->name('admin.customers.delete');

    Route::get('/payments', [PaymentController::class, 'index'])->name('admin.payments');
    Route::get('/admin/appointment-services', [AdminController::class, 'appointmentServices'])->name('admin.appointment_services');

    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/staff/dashboard', [StaffController::class, 'index'])->name('staff.dashboard');

    Route::get('/staff/appointments', [StaffController::class, 'appointments'])->name('staff.appointments');
    Route::post('/staff/appointments/{appointment}/update-status', [StaffController::class, 'updateStatus'])->name('staff.appointments.updateStatus');
    Route::get('/staff/appointments/{appointment}/complete', [StaffController::class, 'completeForm'])->name('staff.appointments.completeForm');
    Route::post('/staff/appointments/{appointment}/complete', [StaffController::class, 'complete'])->name('staff.appointments.complete');


    Route::post('/accounting/payments/{payment}/update', [AccountingController::class, 'update'])->name('accounting.payments.update');
    Route::get('/accounting/payments', [PaymentController::class, 'index'])->name('accounting.payments.index');
    Route::get('/accounting/payments/create', [PaymentController::class, 'create'])->name('accounting.payments.create');
    Route::post('/accounting/payments', [PaymentController::class, 'store'])->name('accounting.payments.store');

    Route::get('/admin/appointments/{appointment}/complete', [AppointmentController::class, 'completeForm'])->name('admin.appointments.completeForm');
    Route::put('/admin/appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('admin.appointments.complete');
    Route::get('/admin/appointments/completed', [AppointmentController::class, 'completed'])->name('admin.appointments.completed');

});

Route::put('/hesap/guncelle-sifre', [HesapController::class, 'updatePassword'])->name('hesap.password.update');

Route::get('/api/available-times', [AppointmentController::class, 'getAvailableTimes'])->name('appointment.availableTimes');;

Route::middleware(['auth'])->group(function () {
    Route::get('/staff/appointments/{id}/complete', [AppointmentController::class, 'showCompleteForm'])->name('staff.appointments.completeForm');
});

Route::put('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');

Route::get('/appointments/my', [AppointmentController::class, 'myAppointments'])->name('appointments.myAppointments');

Route::get('/randevularim/filter', [AppointmentController::class, 'filter'])->name('appointments.filter');

Route::get('/get-appointment-details', [PaymentController::class, 'getAppointmentDetails']);
Route::get('/accounting/payments/appointment-info/{appointment}', [PaymentController::class, 'getAppointmentInfo']);


Route::get('/admin/dashboard', [AdminController::class, 'showDashboard'])->name('admin.dashboard');
Route::get('/admin/stats/package', [AdminController::class, 'monthlyPackageAppointments'])->name('admin.stats.package');
Route::get('/admin/stats/customer', [AdminController::class, 'customerEarnings'])->name('admin.stats.customer');

Route::get('/admin/stats/staff', [AdminController::class, 'staffAppointments'])->name('admin.stats.staff');


Route::get('/admin/customers/search', [AppointmentController::class, 'searchCustomers'])->name('admin.customers.search');


Route::get('/admin/customers/autocomplete', [AdminController::class, 'autocomplete'])->name('admin.customers.autocomplete');



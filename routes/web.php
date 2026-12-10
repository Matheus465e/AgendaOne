<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProfessionalController;
use App\Http\Controllers\WorkingHourController;
use App\Http\Controllers\PublicBookingController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\FinanceController;


// ==========================================
// PÁGINA INICIAL DO AGENDAONE
// ==========================================

Route::get('/', function () {
    return view('welcome');
})->name('home');


// ==========================================
// DESCONECTAR
// ==========================================

Route::get('/desconectar', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
});


// ==========================================
// AGENDAMENTO PÚBLICO
// ==========================================

Route::get('/agendar/{business}', [PublicBookingController::class, 'index'])
    ->name('booking.index');

Route::get('/agendar/{business}/servico/{service}', [PublicBookingController::class, 'create'])
    ->name('booking.create');

Route::post('/agendar/{business}/servico/{service}', [PublicBookingController::class, 'store'])
    ->name('booking.store');


// ==========================================
// PAINEL ADMINISTRATIVO
// ==========================================

Route::middleware(['auth'])->group(function () {

    // DASHBOARD

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // CLIENTES

    Route::get('/clients', [ClientController::class, 'index'])
        ->name('clients.index');


    // SERVIÇOS

    Route::resource('services', ServiceController::class)
        ->except(['show']);


    // PROFISSIONAIS

    Route::resource('professionals', ProfessionalController::class)
        ->except(['show']);


    // HORÁRIOS DE TRABALHO

    Route::get('/working-hours', [WorkingHourController::class, 'index'])
        ->name('working-hours.index');

    Route::get('/working-hours/{professional}/edit', [WorkingHourController::class, 'edit'])
        ->name('working-hours.edit');

    Route::put('/working-hours/{professional}', [WorkingHourController::class, 'update'])
        ->name('working-hours.update');


    // AGENDAMENTOS

    Route::get('/appointments', [AppointmentController::class, 'index'])
        ->name('appointments.index');

    Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])
        ->name('appointments.updateStatus');


    // FINANCEIRO

    Route::get('/finance', [FinanceController::class, 'index'])
        ->name('finance.index');

    Route::post('/finance/payments', [FinanceController::class, 'store'])
        ->name('finance.store');

    Route::patch('/finance/payments/{payment}/status', [FinanceController::class, 'updateStatus'])
        ->name('finance.updateStatus');


    // DESPESAS

    Route::resource('expenses', ExpenseController::class)
        ->only(['index', 'create', 'store', 'destroy']);

});


// ==========================================
// AUTENTICAÇÃO LARAVEL BREEZE
// ==========================================

require __DIR__.'/auth.php';
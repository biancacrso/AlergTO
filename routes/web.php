<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HealthUnitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\SubstanceController;
use App\Http\Controllers\AllergyRecordController;
use App\Http\Controllers\AuditLogController;

Route::get('/', function () {

    if (auth()->check()) {
        return redirect()->route('patients.index');
    }

    return redirect()->route('login');

});

    // Página pública de privacidade
    Route::view('/privacidade', 'privacy')
        ->name('privacy');

    // Rotas de usuários autenticados e ativos
    Route::middleware(['auth', 'active'])->group(function () {

    Route::get('/dashboard', function () {
        return redirect()->route('patients.index');
    })->name('dashboard');

    // Pacientes
    Route::resource(
        'patients',
        PatientController::class
    );

    // Substâncias
    Route::resource(
        'substances',
        SubstanceController::class
    )->except([
        'show',
    ]);

    // Registros de alergias
    Route::resource(
        'patients.allergy-records',
        AllergyRecordController::class
    )->only([
        'create',
        'store',
        'edit',
        'update',
        'destroy',
    ])->scoped();

    // Estado do histórico de alergias
    Route::patch(
        '/patients/{patient}/allergy-status',
        [AllergyRecordController::class, 'updateStatus']
    )->name('patients.allergy-status.update');

    // Rotas exclusivas do administrador
    Route::middleware('admin')->group(function () {

        // Unidades de saúde
        Route::resource(
            'health-units',
            HealthUnitController::class
        )->only([
            'index',
            'create',
            'store',
            'edit',
            'update',
        ]);

        // Usuários
        Route::resource(
            'users',
            UserController::class
        )->only([
            'index',
            'create',
            'store',
            'edit',
            'update',
        ]);

        // Ativação e desativação de usuários
        Route::patch(
            '/users/{user}/status',
            [UserController::class, 'toggleStatus']
        )->name('users.status');

        // Formulário de redefinição de senha
        Route::get(
            '/users/{user}/password',
            [UserController::class, 'editPassword']
        )->name('users.password.edit');

        // Redefinição de senha
        Route::patch(
            '/users/{user}/password',
            [UserController::class, 'resetPassword']
        )->name('users.password.update');

        // Auditoria
        Route::resource(
            'audit-logs',
            AuditLogController::class
        )->only([
            'index',
            'show',
        ]);

    });

});

require __DIR__.'/auth.php';
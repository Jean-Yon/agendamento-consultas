<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfessionalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Agendamento de Consultas
|--------------------------------------------------------------------------
*/

// ── Autenticação (públicas) ───────────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// ── Rotas protegidas com Sanctum ─────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);

    // Profissionais
    Route::get('/professionals',                 [ProfessionalController::class, 'index']);
    Route::post('/professionals',                [ProfessionalController::class, 'store']);
    Route::get('/professionals/{professional}',  [ProfessionalController::class, 'show']);

    // Agendamentos
    // GET    /appointments                  → listar do usuário (?date= &professional_id=)
    // POST   /appointments                  → criar
    // GET    /appointments/{id}             → detalhar
    // PATCH  /appointments/{id}/cancel      → cancelar
    Route::get('/appointments',                        [AppointmentController::class, 'index']);
    Route::post('/appointments',                       [AppointmentController::class, 'store']);
    Route::get('/appointments/{appointment}',          [AppointmentController::class, 'show']);
    Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel']);
});

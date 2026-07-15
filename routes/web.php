<?php

use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ActualiteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\ParametreController;
use App\Http\Controllers\PointageController;
use App\Http\Controllers\RapportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AccueilController::class, 'index'])->name('accueil');

Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
Route::post('/connexion', [AuthController::class, 'login'])->name('login.store');
Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/dashboard-stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

    // Pointage : accessible à tout utilisateur connecté (chacun pointe pour lui-même)
    Route::post('/pointage/arrivee', [PointageController::class, 'arrivee'])->name('pointage.arrivee');
    Route::post('/pointage/depart', [PointageController::class, 'depart'])->name('pointage.depart');

    // Demandes d'absence : tout utilisateur peut faire une demande, tout le monde peut voir sa liste (scope selon rôle)
    Route::get('/absences', [AbsenceController::class, 'index'])->name('absences.index');
    Route::get('/absences/creer', [AbsenceController::class, 'create'])->name('absences.create');
    Route::post('/absences', [AbsenceController::class, 'store'])->name('absences.store');

    Route::middleware('role:admin,manager')->group(function () {
        Route::post('/absences/{absence}/approuver', [AbsenceController::class, 'approuver'])->name('absences.approuver');
        Route::post('/absences/{absence}/rejeter', [AbsenceController::class, 'rejeter'])->name('absences.rejeter');

        Route::get('/rapports', [RapportController::class, 'index'])->name('rapports.index');
        Route::get('/rapports/export-pdf', [RapportController::class, 'exportPdf'])->name('rapports.pdf');
        Route::get('/rapports/export-csv', [RapportController::class, 'exportCsv'])->name('rapports.csv');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('employes', EmployeController::class)->except(['show', 'destroy']);
        Route::post('/employes/{employe}/toggle-actif', [EmployeController::class, 'toggleActif'])->name('employes.toggle-actif');

        Route::resource('departments', DepartmentController::class)->except(['show', 'destroy']);

        Route::get('/parametres', [ParametreController::class, 'edit'])->name('parametres.edit');
        Route::put('/parametres', [ParametreController::class, 'update'])->name('parametres.update');

        Route::resource('actualites', ActualiteController::class)->except(['show']);
    });
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\ResultatExamenControler;
use App\Http\Controllers\ParlonsEcoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MediathequeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\Dashboard\ActualiteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\AnnonceController;
use App\Http\Controllers\Dashboard\ListeRepartitionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Dashboard\FiliereController;
use App\Http\Controllers\Dashboard\DocumentController;
use App\Http\Controllers\Dashboard\EventController;
use App\Http\Controllers\Dashboard\MotDoyenController;

Route::get('/home', [DashboardController::class, 'index'])->name('home');

/*****************************************************************************************************************************************
**                                                                                                                                      **
**                               PROFESSEUR ROUTE                                                                                       ** 
**                                                                                                                                      **
*****************************************************************************************************************************************/  
Route::get('/professeurs', [ProfesseurController::class, 'index'])->name('professeurs.index');
Route::get('/professeurs/create', [ProfesseurController::class, 'create'])->name('professeurs.create');
Route::post('/professeurs', [ProfesseurController::class, 'store'])->name('professeurs.store');
Route::delete('/professeurs/{id}', [ProfesseurController::class, 'destroy'])->name('professeurs.destroy');



/*****************************************************************************************************************************************
**                                                                                                                                      **
**                               RESULTAT D'EXAMEN ROUTE                                                                                ** 
**                                                                                                                                      **
*****************************************************************************************************************************************/  
Route::get('/resultat-examen', [ResultatExamenControler::class, 'resultatExamenIndex'])->name('resultat-examen.index');
Route::get('/resultat-examen/create', [ResultatExamenControler::class, 'resultatExamenCreate'])->name('resultat-examen.create');
Route::post('/resultat-examen', [ResultatExamenControler::class, 'resultatExamenStore'])->name('resultat-examen.store');
Route::get('/resultat-examen/{id}/edit', [ResultatExamenControler::class, 'resultatExamenEdit'])->name('resultat-examen.edit');
Route::post('/resultat-examen/{id}', [ResultatExamenControler::class, 'resultatExamenUpdate'])->name('resultat-examen.update');
Route::delete('/resultat-examen/{id}', [ResultatExamenControler::class, 'resultatExamenDestroy'])->name('resultat-examen.destroy');
Route::get('/resultat-examen/{id}/download/', [ResultatExamenControler::class, 'resultatExamenDownloadPdf'])->name('resultat-examen.download');



/*****************************************************************************************************************************************
**                                                                                                                                      **
**                               PARLONS ECONOMIE ROUTE                                                                                 ** 
**                                                                                                                                      **
*****************************************************************************************************************************************/  
Route::get('/parlons-eco', [ParlonsEcoController::class, 'index'])->name('parlons-eco.index');
Route::get('/parlons-eco/create', [ParlonsEcoController::class, 'create'])->name('parlons-eco.create');
Route::post('/parlons-eco', [ParlonsEcoController::class, 'store'])->name('parlons-eco.store');



/*****************************************************************************************************************************************
**                                                                                                                                      **
**                               ANNONCE ALERTE ROUTE                                                                                       ** 
**                                                                                                                                      **
*****************************************************************************************************************************************/  
Route::get('/annonce', [AnnonceController::class, 'index'])->name('annonce.index');
Route::get('/annonce/create', [AnnonceController::class, 'create'])->name('annonce.create');
Route::post('/annonce/store', [AnnonceController::class, 'store'])->name('annonce.store');
Route::get('/annonce/{id}/', [AnnonceController::class, 'edit'])->name('annonce.edit');
Route::post('/annonce/update', [AnnonceController::class, 'update'])->name('annonce.update');
Route::delete('/annonce/{id}', [AnnonceController::class, 'destroy'])->name('annonce.destroy');
Route::get('/annonce/{id}/download', [AnnonceController::class, 'download'])->name('annonce.download');



/*****************************************************************************************************************************************
**                                                                                                                                      **
**                               LISTE DE REPARTITION ROUTE                                                                             ** 
**                                                                                                                                      **
*****************************************************************************************************************************************/  
Route::get('/liste-repartition', [ListeRepartitionController::class, 'index'])->name('liste-repartition.index');
Route::get('/liste-repartition/create', [ListeRepartitionController::class, 'create'])->name('liste-repartition.create');
Route::post('/liste-repartition/store', [ListeRepartitionController::class, 'store'])->name('liste-repartition.store');
Route::get('/liste-repartition/{id}/edit', [ListeRepartitionController::class, 'edit'])->name('liste-repartition.edit');
Route::post('/liste-repartition/{id}/update', [ListeRepartitionController::class, 'update'])->name('liste-repartition.update');
Route::delete('/liste-repartition/{id}', [ListeRepartitionController::class, 'destroy'])->name('liste-repartition.destroy');   
Route::get('/liste-repartition/{id}/download', [ListeRepartitionController::class, 'download'])->name('liste-repartition.download');



/*****************************************************************************************************************************************
**                                                                                                                                      **
**                               GESTION DES FILIERES ROUTE                                                                             ** 
**                                                                                                                                      **
*****************************************************************************************************************************************/  
Route::get('/filieres', [FiliereController::class, 'index'])->name('filieres.index'); // Afficher toutes les filières
Route::get('/filieres/create', [FiliereController::class, 'create'])->name('filieres.create'); // Afficher le formulaire de création
Route::post('/filieres', [FiliereController::class, 'store'])->name('filieres.store'); // Enregistrer une nouvelle filière
Route::get('/filieres/{id}', [FiliereController::class, 'show'])->name('filieres.show'); // Afficher une filière spécifique
Route::get('/filieres/{id}/edit', [FiliereController::class, 'edit'])->name('filieres.edit'); // Afficher le formulaire d'édition
Route::put('/filieres/{id}', [FiliereController::class, 'update'])->name('filieres.update'); // Mettre à jour une filière
Route::delete('/filieres/{id}', [FiliereController::class, 'destroy'])->name('filieres.destroy'); // Supprimer une filière



/*****************************************************************************************************************************************
**                                                                                                                                      **
**                               GESTION DES DOCUMENT ROUTE                                                                             ** 
**                                                                                                                                      **
*****************************************************************************************************************************************/  
Route::get('documents', [DocumentController::class, 'index'])->name('documents.index');
Route::get('documents/create', [DocumentController::class, 'create'])->name('documents.create');
Route::post('documents', [DocumentController::class, 'store'])->name('documents.store');
Route::get('documents/{id}', [DocumentController::class, 'show'])->name('documents.show');



/*****************************************************************************************************************************************
**                                                                                                                                      **
**                               GESTION DES EVENTS ROUTE                                                                               ** 
**                                                                                                                                      **
*****************************************************************************************************************************************/ 
Route::get('/events', [EventController::class, 'index'])->name('event.index');
Route::get('/events/create', [EventController::class, 'create']);
Route::post('/events', [EventController::class, 'store'])->name('event.store');
Route::get('/events/{event}/edit', [EventController::class, 'edit']);
Route::post('/events/{event}', [EventController::class, 'update']);
Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('event.destroy');
Route::get('/api/events', [EventController::class, 'getEvents']);



/*****************************************************************************************************************************************
**                                                                                                                                      **
**                               GESTION MOT DU DOYEN ROUTE                                                                             ** 
**                                                                                                                                      **
*****************************************************************************************************************************************/ 
Route::get('/mot-du-doyen', [MotDoyenController::class, 'index'])->name('mot-du-doyen.index');


//////////////////////




//route pour creer un evenement
Route::get('/events/new_create', [EventController::class, 'new_event_create']);
Route::post('/events/add', [EventController::class, 'new_event_store'])->name('new.event.store');
Route::get('/new_events', [EventController::class, 'new_index'])->name('new_event.index');

Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
Route::delete('/jobs/{id}', [JobController::class, 'destroy'])->name('jobs.destroy');


Route::get('/mediatheque', [MediathequeController::class, 'index'])->name('mediatheque.index');
Route::get('/mediatheque/create', [MediathequeController::class, 'create'])->name('mediatheque.create');
Route::post('/mediatheque', [MediathequeController::class, 'store'])->name('mediatheque.store');
Route::delete('/mediatheque/{id}', [MediathequeController::class, 'destroy'])->name('mediatheque.destroy');

// Liste des actualités
Route::get('/actualites', [ActualiteController::class, 'index'])->name('actualites.index');

// Formulaire pour ajouter une actualité
Route::get('/actualites/create', [ActualiteController::class, 'create'])->name('actualites.create');

// Enregistrer une nouvelle actualité
Route::post('/actualites', [ActualiteController::class, 'store'])->name('actualites.store');

// Formulaire pour modifier une actualité
Route::get('/actualitesedit/{actualite}', [ActualiteController::class, 'edit'])->name('actualites.edit');

// Mettre à jour une actualité
Route::put('/actualites/{actualite}', [ActualiteController::class, 'update'])->name('actualites.update');

// Supprimer une actualité
Route::delete('/actualites/{actualite}', [ActualiteController::class, 'destroy'])->name('actualites.destroy');




// Route pour lister les utilisateurs
Route::get('users', [UserController::class, 'index'])->name('users.index');

// Route pour afficher le formulaire de création d'un utilisateur
Route::get('users/create', [UserController::class, 'create'])->name('users.create');

// Route pour enregistrer un utilisateur
Route::post('users', [UserController::class, 'store'])->name('users.store');


Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);

Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('change-password', [AuthController::class, 'showChangePasswordForm'])->name('change.password.form');
Route::post('change-password', [AuthController::class, 'changePassword'])->name('change.password');

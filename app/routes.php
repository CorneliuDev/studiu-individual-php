<?php

use App\Controllers\HomeController;
use App\Controllers\CarController;
use App\Controllers\MechanicController;
use App\Controllers\OwnerController;

//Home
$app->get("/", [HomeController::class, 'index']);
// Cars CRUD
$app->get("/cars", [CarController::class, 'index']);
$app->get("/cars/create", [CarController::class, 'create']);
$app->post("/cars/store", [CarController::class, 'store']);
$app->get("/cars/{id}/edit", [CarController::class, 'edit']);
$app->post("/cars/{id}/update", [CarController::class, 'update']);
// afișează pagina de confirmare (GET)
$app->get('/cars/{id}/delete', [CarController::class, 'deleteConfirm']);

// execută ștergerea (POST)
$app->post('/cars/{id}/delete', [CarController::class, 'destroy']);


// Mechanic CRUD
$app->get("/mechanics", [MechanicController::class, 'index']);
$app->get("/mechanics/create", [MechanicController::class, 'create']);
$app->post("/mechanics/store", [MechanicController::class, 'store']);
$app->get("/mechanics/{id}/edit", [MechanicController::class, 'edit']);
$app->post("/mechanics/{id}/update", [MechanicController::class, 'update']);
// GET pentru confirmare
$app->get('/mechanics/{id}/delete', [MechanicController::class, 'deleteConfirm']);
// POST pentru ștergere
$app->post('/mechanics/{id}/delete', [MechanicController::class, 'delete']);


// Owner CRUD
$app->get("/owners", [OwnerController::class, 'index']);
$app->get("/owners/create", [OwnerController::class, 'create']);
$app->post("/owners/store", [OwnerController::class, 'store']);
$app->get("/owners/{id}/edit", [OwnerController::class, 'edit']);
$app->post("/owners/{id}/update", [OwnerController::class, 'update']);
// afișează pagina de confirmare
$app->get('/owners/{id}/delete', [OwnerController::class, 'deleteConfirm']);
// execută ștergerea după confirmare
$app->post('/owners/{id}/delete', [OwnerController::class, 'delete']);

<?php

use Illuminate\Support\Facades\Route;
use Rminchrist\Organisations\Http\Controllers\OrganisationController;

Route::apiResource('organisations', OrganisationController::class);
Route::get('organisations/{organisation}/ancestors', [OrganisationController::class, 'ancestors']);
Route::get('organisations/{organisation}/descendants', [OrganisationController::class, 'descendants']);

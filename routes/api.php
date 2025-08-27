<?php

use App\Filament\App\Resources\API\SurtugCollectionResource;
use App\Filament\App\Resources\API\SurtugItemCollectionResource;
use App\Http\Controllers\API\SurtugController;
use App\Models\Surtug\Surtug;
use App\Models\Surtug\SurtugItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::apiResource('/surtug', SurtugController::class)->except('created_at','updated_at');

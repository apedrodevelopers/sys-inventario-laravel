<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

Route::get("/", [HomeController::class, "index"]);

Route::get("/produtos/{id}/delete", [ProdutoController::class, "delete"]);
Route::get("/produtos/{id}/deletar", [ProdutoController::class, "destroy"]);
Route::post("/produtos/{id}/update", [ProdutoController::class, "update"]);

Route::resource("produtos", ProdutoController::class);


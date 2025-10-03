<?php

use App\Http\Controllers\BillController;
use Illuminate\Support\Facades\Route;

Route::get("/health", function () {
    return response()->json(["status" => "ok"]);
});

Route::apiResource('bills', BillController::class);

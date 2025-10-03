<?php

use App\Http\Controllers\BillController;
use Illuminate\Support\Facades\Route;

Route::get("/health", function () {
    return response()->json(["status" => "ok"]);
});

Route::get('bills/summary', [BillController::class, 'summary']);
Route::apiResource('bills', BillController::class);

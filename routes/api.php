<?php

use App\Http\Controllers\BillController;
use Illuminate\Support\Facades\Route;

Route::get("/health", function () {
    return response()->json(["status" => "ok"]);
});

Route::get('bills/summary', [BillController::class, 'summary']);
Route::get('bills/expiring-soon', [BillController::class, 'expiringSoon']);
Route::post('bills/saveAll', [BillController::class, 'saveAll']);
Route::apiResource('bills', BillController::class);

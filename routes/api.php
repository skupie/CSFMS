<?php

use App\Http\Controllers\Api\Admin\DepositController as AdminDepositController;
use App\Http\Controllers\Api\Admin\DueSummaryController as AdminDueSummaryController;
use App\Http\Controllers\Api\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Api\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Member\MemberDashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:5,1');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::prefix('admin')->middleware('role:admin')->group(function () {
        // Members
        Route::get('/members', [AdminMemberController::class, 'index']);
        Route::post('/members', [AdminMemberController::class, 'store']);
        Route::get('/members/{member}', [AdminMemberController::class, 'show']);
        Route::match(['put', 'patch'], '/members/{member}', [AdminMemberController::class, 'update']);
        Route::delete('/members/{member}', [AdminMemberController::class, 'destroy']);

        // ✅ NEW: Export all members
        Route::get('/members/export/pdf', [AdminReportController::class, 'membersPdf']);
        Route::get('/members/export/excel', [AdminReportController::class, 'membersExcel']);

        // Deposits
        Route::get('/deposits', [AdminDepositController::class, 'index']);
        Route::post('/deposits', [AdminDepositController::class, 'store']);
        Route::get('/deposits/{deposit}', [AdminDepositController::class, 'show']);
        Route::match(['put', 'patch'], '/deposits/{deposit}', [AdminDepositController::class, 'update']);
        Route::delete('/deposits/{deposit}', [AdminDepositController::class, 'destroy']);

        // Due Summary
        Route::get('/due-summary', [AdminDueSummaryController::class, 'index']);
    });

    Route::prefix('member')->middleware('role:member')->group(function () {
        Route::get('/profile', [MemberDashboardController::class, 'profile']);
        Route::get('/ledger', [MemberDashboardController::class, 'ledger']);
        Route::get('/due-summary', [MemberDashboardController::class, 'dueSummary']);
        Route::get('/share-details', [MemberDashboardController::class, 'shareDetails']);
    });
    Route::middleware('auth:sanctum')->group(function () {
    Route::get('/nominee/{id}/image', [NomineeController::class, 'getNomineeImage']);
    });
});
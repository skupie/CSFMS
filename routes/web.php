<?php

use App\Http\Controllers\MemberReportController;
use App\Livewire\Deposits\DepositManager;
use App\Livewire\Members\MemberLedger;
use App\Livewire\Members\MemberManager;
use App\Livewire\Members\MemberDueSummary;
use App\Livewire\Members\ShareDetails;
use App\Livewire\Reports\DueSummary;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        $user = request()->user();

        return $user->isAdmin()
            ? redirect()->route('admin.members')
            : redirect()->route('member.dashboard');
    })->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/members', MemberManager::class)->name('admin.members');
        Route::get('/admin/deposits', DepositManager::class)->name('admin.deposits');
        Route::get('/admin/due', DueSummary::class)->name('admin.due');
        Route::get('/members/reports/pdf-all', [MemberReportController::class, 'exportAllPdf'])->name('members.reports.pdf-all');
        Route::get('/members/reports/excel-all', [MemberReportController::class, 'exportAllExcel'])->name('members.reports.excel-all');
    });

    Route::middleware('role:member')->group(function () {
        Route::get('/member/dashboard', MemberLedger::class)->name('member.dashboard');
        Route::get('/member/share-details', ShareDetails::class)->name('member.share-details');
        Route::get('/member/due-summary', MemberDueSummary::class)->name('member.due-summary');
    });

    Route::get('/members/{member}/reports/pdf', [MemberReportController::class, 'exportPdf'])
        ->name('members.reports.pdf');

    Route::get('/members/{member}/reports/excel', [MemberReportController::class, 'exportExcel'])
        ->name('members.reports.excel');
});

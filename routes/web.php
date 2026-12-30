<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('admin/login');
});

// Admin-only full CSV export of recruitment applications. Plain GET so the
// browser downloads a completed file instead of a timed-out Livewire stream.
Route::get('/admin/recruitment/download-all', [App\Http\Controllers\Recruitment\AdminExportController::class, 'downloadAll'])
    ->middleware(['web'])
    ->name('recruitment.download-all');

Route::get('/admin/recruitment/download-rejected', [App\Http\Controllers\Recruitment\AdminExportController::class, 'downloadRejected'])
    ->middleware(['web'])
    ->name('recruitment.download-rejected');

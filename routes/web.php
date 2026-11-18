
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaffController;

Route::get('/', function () {
    return redirect()->route('staff.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('staff.index');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {

    // Semua pengguna yang login boleh melihat dan mengelola Staff
    Route::resource('staff', StaffController::class)
        ->except(['destroy']);

    // Hanya Admin yang boleh menghapus Staff
    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('staff.destroy');
});

require __DIR__.'/auth.php';

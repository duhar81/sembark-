<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\AdminController;
Route::redirect('/', '/login');//Auto redirect to login
Route::middleware(['auth:sanctum','verified'])->group(function(){
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/short-urls', [ShortUrlController::class, 'index'])->name('shorturls.index');
    Route::post('/short-urls', [ShortUrlController::class, 'store'])->name('shorturls.store');
Route::get('/s/{code}', [ShortUrlController::class, 'resolve'])->name('shorturls.resolve');

    Route::post('/invite', [InvitationController::class, 'send'])->name('invite.send');
    
});

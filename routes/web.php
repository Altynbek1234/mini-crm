<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\WidgetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/widget', [WidgetController::class, 'show'])->name('widget');
Route::get('/widget/embed', function () {
    return view('widget_embed');
});

Route::get('/iframe-test', function () {
    return view('iframe-test');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/tickets', function () {
        $user = auth()->user();
        if (!$user->hasAnyRole(['admin', 'manager'])) {
            abort(403, 'Access denied');
        }
        return view('admin.tickets', ['user_role' => $user->getRoleNames()->first()]);
    })->name('admin.tickets');
    
    Route::get('/admin/settings', function () {
        $user = auth()->user();
        if (!$user->hasRole('admin')) {
            abort(403, 'Only admin can access this page');
        }
        return view('admin.settings');
    });
    
    Route::get('/manager/dashboard', function () {
        $user = auth()->user();
        if (!$user->hasRole('manager')) {
            abort(403, 'Only manager can access this page');
        }
        return view('manager.dashboard');
    });
});

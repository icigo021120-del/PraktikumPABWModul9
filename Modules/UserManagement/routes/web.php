<?php

use Illuminate\Support\Facades\Route;
use Modules\UserManagement\Http\Controllers\UserManagementController;

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::resource('admin/users', UserManagementController::class)
        ->except(['show'])
        ->parameters(['users' => 'user'])
        ->names('admin.users');
});

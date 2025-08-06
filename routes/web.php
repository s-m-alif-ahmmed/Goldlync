<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/', function () {
    return redirect('/admin/login');
});
Route::get('/run-migrate', function () {
    Artisan::call('migrate');
    return 'Database migration completed successfully!';
});

Route::get('/run-migrate-fresh', function () {
    Artisan::call('migrate:fresh --seed');
    return 'Database migration and seeding completed successfully!';
});

Route::get('/run-optimize-clear', function () {
    Artisan::call('optimize:clear');
    return 'Application cache cleared and optimized!';
});




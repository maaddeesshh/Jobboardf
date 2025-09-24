<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\MyJobApplicationController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\MyJobController;
use App\Models\JobApplication;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/' , function(){
    return redirect()-> route('jobs.index');
});
Route::resource('jobs', JobController::class);
Route::get('login', fn() => to_route('auth.create'))->name('login');
Route::resource('auth', AuthController::class)
    ->only(['create', 'store']);

Route::delete('logout', fn() => to_route('auth.destroy'))->name('logout');
Route::delete('auth', [AuthController::class, 'destroy'])
        ->name('auth.destroy');  
        
        
Route::middleware('auth')->group(function(){// all the routes specifies will have the middlewares
    // Nested resource under jobs, only create/store, with {id} param instead of {job}
    Route::resource('jobs.application', JobApplicationController::class)
        ->only(['create', 'store'])
        ->parameters(['jobs' => 'id']);


    Route::resource('my-job-applications', MyJobApplicationController::class)
        ->only(['index', 'destroy']);  
    Route::resource('employer', EmployerController::class)
        ->only(['create', 'store']);

    Route::middleware('employer')->resource('my-job', MyJobController::class);
        

});//allow application if you're authenticated
                
<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SocialAccountController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



// User
Route::get('/users', [UserController::class, 'index'])->name('users.show'); // show all the user
Route::get('/users/all/{id}', [UserController::class, 'all'])->name('users.show-all'); // show all the social-account and projects under an user
Route::post('/users', [UserController::class, 'store'])->name('users.create'); // create an user
Route::post('/user-update/{id}' , [UserController::class,'update'])->name('users.update');  // update an user
Route::get('/user-delete/{id}', [UserController::class,'destroy'])->name('users.delete'); // Delete the user



// Social-Account
Route::get('/user/{id}/social-account', [SocialAccountController::class, 'index'])->name('social-account.show');  // show a social-account under an user 
Route::post('/user/{id}/social-account', [SocialAccountController::class, 'store'])->name('social-account.create'); // create social-account under an user 
Route::post('/user/social-account-update/{id}', [SocialAccountController::class,'update'])->name('social-account-update'); // Update the social-account of an user 
Route::get('/user/social-account-delete/{id}', [SocialAccountController::class,'destroy'])->name('social-account.delete'); // Delete the social-account of an user






// Project 
Route::get('/users/{id}/projects', [ProjectController::class, 'index'])->name('projects.show');  // show projects under an user 
Route::post('/users/{id}/projects', [ProjectController::class, 'store'])->name('projects.create'); // create projects under an user 
Route::post('/user/{id}/projects-update/{project_id}' , [ProjectController::class,'update'])->name('projects.update'); // update projects of an user 
Route::get('/user/{id}/projects-delete/{project_id}', [ProjectController::class, 'destroy'])->name('projects.delete');  // Delete 1 project of an user


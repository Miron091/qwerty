<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use \App\Http\Controllers\RoleRequestController;
use \App\Http\Controllers\AdminRoleRequestController;
use \App\Http\Controllers\ProfileController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/HelloPage', function (){
    return view('Hello');
});

Route::get('/students/create', function (){
   return view('students.createStudent');
});

//php artisan serve
Route::get('/posts/create', [App\Http\Controllers\PostController::class, 'create'])->name("posts.create");
Route::post('posts', [App\Http\Controllers\PostController::class, 'store'])->name('posts.store');


Route::get('/posts/edit/{id}', [\App\Http\Controllers\PostController::class, 'edit'])->name('posts.edit');

Route::put('/posts/{id}', [App\Http\Controllers\PostController::class, 'update'])->name('posts.update');


Route::get('/posts', [App\Http\Controllers\PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{id}', [App\Http\Controllers\PostController::class, 'show'])->name('posts.show');
Route::delete('posts/{id}', [App\Http\Controllers\PostController::class, 'destroy'])->name('posts.destroy');

Route::middleware('guest')->group(function (){
    Route::get('/register',[AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.post');

    Route::get('/login',[AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',[AuthController::class, 'login'])->name('login.post');

});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard',[ProfileController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('role-requests/create',[RoleRequestController::class, 'create'])->name('role_requests.create');
    Route::post('role-requests',[RoleRequestController::class, 'store'])->name('role_requests.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('/role-requests', [AdminRoleRequestController::class, 'index'])->name('role_requests.index');

    Route::patch('/role-requests/{roleRequest}/approve',[AdminRoleRequestController::class, 'approve'])
        ->name('role_requests.approve');
    Route::patch('/role-requests/{roleRequest}/reject',[AdminRoleRequestController::class, 'reject'])
        ->name('role_requests.reject');
});

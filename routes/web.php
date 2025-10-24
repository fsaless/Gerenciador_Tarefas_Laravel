<?php

use App\Http\Controllers\Main;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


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


Route::middleware('CheckLogout')->group(function () {
   //Routes that do not require authentication
   Route::get('/login', [Main::class, 'login'])->name('login');
   Route::post('/login_submit', [Main::class, 'login_submit'])->name('login_submit');
   Route::get('/new_user', [Main::class, 'new_user'])->name('new_user');
   Route::get('/new_user_submit', [Main::class, 'new_user_submit'])->name('new_user_submit');
   Route::get('/new_pswd', [Main::class, 'new_pswd'])->name('new_pswd');
   Route::post('/new_pswd_submit', [Main::class, 'new_pswd_submit'])->name('new_pswd_submit');
});

Route::middleware('CheckLogin')->group(function () {
   //Routes that do not require authentication
   Route::get('/', [Main::class, 'index'])->name('index');
   Route::get('/logout', [Main::class, 'logout'])->name('logout');

   //tasks
   Route::get('/new_task', [Main::class, 'new_task'])->name('new_task');
   Route::post('/new_task_submit', [Main::class, 'new_task_submit'])->name('new_task_submit');

   //tasks edit
   Route::get('/edit_task/{id}', [Main::class, 'edit_task'])->name('edit_task');
   Route::post('/edit_task_submit', [Main::class, 'edit_task_submit'])->name('edit_task_submit');

   //tasks delete
   Route::get('/delete_task/{id}', [Main::class, 'delete_task'])->name('delete_task');
   Route::get('/delete_task_confirm/{id}', [Main::class, 'delete_task_confirm'])->name('delete_task_confirm'); 
   
   //search
   Route::post('/search_submit', [Main::class, 'search_submit'])->name('search_submit');
   Route::get('/filter/{filter}', [Main::class, 'filter'])->name('filter');
});


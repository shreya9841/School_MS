<?php

use App\Models\User;
use App\Models\UserInfo;

use App\Http\Controllers\UserController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

Route::get('/', function () {
    return view('welcome');
   
});

// public function latestNotices()
// {
//     $notices = Notice::orderBy('date', 'desc')->take(4)->get();
//     return view('welcome', ['notices' => $notices]);
// }

// Home
Route::get('/home', [UserController::class, 'home'])->name('home');
// Create User
Route::get('/create', [UserController::class, 'create'])->name('create');
//store
Route::post('/store', [UserController::class, 'store'])->name('store');
// View All Data
Route::get('/index', [UserController::class, 'index'])->name('index');
// Delete User or Destroy

Route::delete('/delete-name/{id}', [UserController::class, 'destroyUder'])->name('delete-name');

// Edit User
Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit-user');
//Update
Route::patch('/update/{id}', [UserController::class, 'update'])->name('update-user');

// Register
Route::get('/register', [RegisteredUserController::class, 'create']);
//Register store
Route::post('/register', [RegisteredUserController::class, 'store']);
// Login
Route::get('/login', [SessionController::class, 'create']);
Route::post('/login', [SessionController::class, 'store']);
// Logout
Route::post('/logout', [SessionController::class, 'destroy']);


// Route::group(['prefix' => 'service', 'as' => 'service.'], function () {
//     Route::post('/index', function () {
//         return view('welcome');
//     })->name('create');
// });s

Route::get('/about', function () {
    return view('about');
})->name('about');

//NOTICE


Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');

// Create notice
Route::get('/notices/create', [NoticeController::class, 'create'])->name('notices.create');

//store notice
Route::post('/notices/store', [NoticeController::class, 'store'])->name('notices.store');


//Update notice
Route::put('/notices/{id}', [NoticeController::class, 'update'])->name('update-notice');

// Edit notice
Route::get('/notices/{id}/edit', [NoticeController::class, 'edit'])->name('edit-notice');

// Delete notice or Destroy
Route::delete('/notices/{id}', [NoticeController::class, 'destroy'])->name('delete-notice');

//display few notices in homepage
Route::get('/', [NoticeController::class, 'latestNotices'])->name('notices');

// Route::get('/events', function () {
//     return view('events');
// })->name('events');

Route::get('/events', [EventController::class, 'index'])->name('events.index');

// Create events
Route::get('/events/create', [EventController::class, 'create'])->name('events.create');

//store events
Route::post('/events/store', [EventController::class, 'store'])->name('events.store');

//Update events
Route::put('/events/{id}', [EventController::class, 'update'])->name('update-event');

// Edit events
Route::get('/events/{id}/edit', [EventController::class, 'edit'])->name('edit-event');

// Delete User or Destroy
Route::delete('/delete/{id}', [EventController::class, 'destroy'])->name('delete-event');

//display few events in homepage
Route::get('/', [EventController::class, 'latestEvents'])->name('event');

// routes/web.php
Route::get('/events/{id}', [EventController::class, 'show'])->name('events.more');

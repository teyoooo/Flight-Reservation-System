<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthManager;
use App\Http\Middleware\CheckRole;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DeleteUserController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\PassengerController;


// Route::get('/', function () {
//     return view('welcome');
// })->name('home');

Route::redirect('/', '/login');

Route::get('/login', [AuthManager::class, 'login'])->name('login');
Route::post('/login', [AuthManager::class, 'loginPost'])->name('login.post');

Route::get('/registration', [AuthManager::class, 'registration'])->name('registration');
Route::post('/registration', [AuthManager::class, 'registrationPost'])->name('registration.post');

Route::get('/logout', [AuthManager::class, 'logout'])->name('logout');




Route::group(['middleware' => [CheckRole::class . ':admin']], function () {
    Route::get('/admin/index', function () {
        // This route will be accessible only to admin users
        return view('admin.index');
    })->name('admin.index');
});

Route::group(['middleware' => [CheckRole::class . ':user']], function () {
    Route::get('/user/userpanel', function () {
        // This route will be accessible only to regular users
        return view('user.userpanel');
    })->name('user.userpanel');
});

Route::get('/admin/userview', [AuthManager::class, 'userView'])->name('admin.userview');

// Route::get('/admin/userview', function () {
//     return  view('admin.userview');
// });

Route::get('/users', [UserController::class, 'index'])->name('users.index');


// route for editing a user
Route::get('/admin/edituser/{id}', [UserController::class, 'editUser'])->name('admin.edituser');

// route for updating users
Route::put('/admin/update/{id}', [UserController::class, 'update'])->name('admin.update');

//route for deleting users
Route::delete('/admin/deleteuser/{id}', [DeleteUserController::class, 'destroy'])->name('admin.deleteuser');

Route::post('/admin/storeuser', [AuthManager::class, 'storeuser'])->name('admin.storeuser');

Route::get('/admin/addflight', [AdminController::class, 'showAddFlightForm'])->name('admin.addflight');

Route::post('/user/userpanel', [FlightController::class, 'store'])->name('flight.store');

Route::resource('/user/userpanel', 'FlightController');

Route::get('/admin/passenger', [PassengerController::class, 'index'])->name('admin.passenger');

Route::get('/passengers/{passenger}/edit', [PassengerController::class, 'edit'])->name('passenger.edit');

Route::put('/passengers/{passenger}', [PassengerController::class, 'update'])->name('passenger.update');



Route::get('/user/userpanel', 'FlightController@userPanel');
Route::get('/user/userpanel/{id}', 'FlightController@show');
Route::post('/user/userpanel', 'FlightController@store');


Route::get('/user/panel', [FlightController::class, 'userPanel'])->name('user.userpanel');

Route::get('/flights/search', [FlightController::class, 'search'])->name('flights.search');

Route::get('/user/panel', [UserPanelController::class, 'show'])->name('userpanel.show');
Route::post('/user/panel', [UserPanelController::class, 'update'])->name('userpanel.update');
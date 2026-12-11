<?php

use App\Http\Controllers\CalculateController;
use App\Http\Controllers\Pages;
use App\Http\Controllers\Users;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;


Route::get('/', function() {
    $statuses = DB::table('web_dev.statuses') -> get();
    return view('user.create', compact('statuses'));
})->name('MainPage');


Route::get('simpleForm', [CalculateController::class, 'index']);

Route::post('simpleForm', [CalculateController::class, 'compute'])->name('compute.Submit');

Route::get('admin', [Pages::class, 'admin'])->name('samplePage');

Route::get('sample', [Pages::class, 'sample']);

Route::get('form', [Pages::class, 'form']);

Route::get('login', [Pages::class, 'login']);

Route::get('user1', [Pages::class, 'user1']);

Route::group(['prefix' => 'user2'], function(){

    //Route::get('/{id}', [Pages::class, 'user2']);
    
    Route::get('/edit/{id}', [Pages::class, 'editUser'])->name('userEdit');

    Route::post('/add', [Users::class, 'add'])->name('user.submit');

    Route::get('/list', [Users::class, 'usersView'])->name('users.list');

});

Route::get('user/edit/{id}/{name}', [Pages::class, 'Edit']);

/*Route::fallback(function() {

    return redirect() -> Route('MainPage');

});*/


/* Route::fallback(function(){

    return "
        <h1> 404 Page Not Found </h1>
        <img src='/img/image.png' alt='404 Not Found'>
    ";

}); */


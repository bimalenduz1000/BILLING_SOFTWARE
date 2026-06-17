<?php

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
*/

// Route::get('/', function () {
//     return view('welcome');
// });

//Index Page
//Route::get('/','App\Http\Controllers\AppController@index');

//Party Route
Route::get('/addParty','App\Http\Controllers\PartyController@addParty') -> name('add-party');
Route::post('/createParty','App\Http\Controllers\PartyController@createParty')-> name('create-party');
Route::get('/manageParty','App\Http\Controllers\PartyController@manageParty') -> name('manageParty');
Route::get('/editParty/{id}','App\Http\Controllers\PartyController@editParty') -> name('editParty');
Route::PUT('/editPostParty/{id}','App\Http\Controllers\PartyController@editPostParty') -> name('editPostParty');
Route::get('/ShowdeleteParty/{id}','App\Http\Controllers\PartyController@ShowdeleteParty') -> name('ShowdeleteParty');
Route::delete('/deleteParty/{id}','App\Http\Controllers\PartyController@deleteParty') -> name('deleteParty');



//GST Route
Route::get('/addBill','App\Http\Controllers\GSTController@addBill') -> name('addBill');
Route::get('/manageBill','App\Http\Controllers\GSTController@manageBill') -> name('manageBill');
//Route::get('/vendorBill','App\Http\Controllers\GSTController@vendorBill');
Route::post('/CreateGSTBill','App\Http\Controllers\GSTController@CreateGSTBill')-> name('CreateGSTBill');

// Soft Delete Route
Route::get('/deleteBill/{table}/{id}','App\Http\Controllers\AppController@deleteBill') -> name('deleteBill');

//Resource Controller Routes
Route::resource('vendor-invoice',UserController::class);

Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

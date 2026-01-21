<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;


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

Route::resource('students', StudentController::class);

Route::get('/', function () {
 //   return view('welcome');
       return   view('index');
})->name('home');

Route::get('/add-student', function () {
    return view('add_student');
})->name('add.student');




Route::post('/add-student', [StudentController::class, 'addStudent']);

Route::get('/show-student', [StudentController::class, 'index'])
     ->name('show_student');

     Route::get('/edit_student/{id}', [StudentController::class, 'edit'])
     ->name('edit_student');
     
   Route::put('/students/{id}', [StudentController::class, 'update'])
    ->name('students.update');

     Route::delete('/delete-student/{id}', [StudentController::class, 'destroy'])
     ->name('delete_student');     
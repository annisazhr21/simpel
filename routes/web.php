<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Analyscontroller;
use App\Http\Controllers\Admin\Opdcontroller;
use App\Http\Controllers\Admin\Programmercontroller;
use App\Http\Controllers\Admin\Pimpinancontroller;
use App\Http\Controllers\Admin\Permintaancontroller;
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

Route::get('/admin/permintaan/cetak.blade.php', [PermintaanController::class, 'downloadpdf'])->name('downloadpdf');


// Route::get('/permintaan/cetak.blade.php', [PermintaanController::class, 'downloadpdf']);

Route::get('/', function () {
    return view('welcome');
});


//Authentication
Auth::routes([
  'register' => false, // Registration Routes...
  'reset' => false, // Password Reset Routes...
  'verify' => false, // Email Verification Routes...
]);

Route::get('/home', 'Admin\HomeController@index');
Route::get('/admin/home', 'Admin\HomeController@index');
Route::get('/admin/change', 'Admin\HomeController@change');
Route::post('/admin/change_password', 'Admin\HomeController@change_password');

//Jurusan
Route::get('/admin/jurusan', 'Admin\JurusanController@read');
Route::get('/admin/jurusan/add', 'Admin\JurusanController@add');
Route::post('/admin/jurusan/create', 'Admin\JurusanController@create');
Route::get('/admin/jurusan/edit/{id}', 'Admin\JurusanController@edit');
Route::post('/admin/jurusan/update/{id}', 'Admin\JurusanController@update');
Route::get('/admin/jurusan/delete/{id}', 'Admin\JurusanController@delete');

//Kelas
Route::get('/admin/kelas', 'Admin\KelasController@read');
Route::get('/admin/kelas/add', 'Admin\KelasController@add');
Route::post('/admin/kelas/create', 'Admin\KelasController@create');
Route::get('/admin/kelas/edit/{id}', 'Admin\KelasController@edit');
Route::post('/admin/kelas/update/{id}', 'Admin\KelasController@update');
Route::get('/admin/kelas/delete/{id}', 'Admin\KelasController@delete');

//Semester
Route::get('/admin/semester', 'Admin\SemesterController@read');
Route::get('/admin/semester/add', 'Admin\SemesterController@add');
Route::post('/admin/semester/create', 'Admin\SemesterController@create');
Route::get('/admin/semester/edit/{id}', 'Admin\SemesterController@edit');
Route::post('/admin/semester/update/{id}', 'Admin\SemesterController@update');
Route::get('/admin/semester/delete/{id}', 'Admin\SemesterController@delete');

//Fakultas
Route::get('/admin/fakultas', 'Admin\FakultasController@read');
Route::get('/admin/fakultas/add', 'Admin\FakultasController@add');
Route::post('/admin/fakultas/create', 'Admin\FakultasController@create');
Route::get('/admin/fakultas/edit/{id}', 'Admin\FakultasController@edit');
Route::post('/admin/fakultas/update/{id}', 'Admin\FakultasController@update');
Route::get('/admin/fakultas/delete/{id}', 'Admin\FakultasController@delete');

//Kampus
Route::get('/admin/kampus', 'Admin\KampusController@read');
Route::get('/admin/kampus/add', 'Admin\KampusController@add');
Route::post('/admin/kampus/create', 'Admin\KampusController@create');
Route::get('/admin/kampus/edit/{id}', 'Admin\KampusController@edit');
Route::post('/admin/kampus/update/{id}', 'Admin\KampusController@update');
Route::get('/admin/kampus/delete/{id}', 'Admin\KampusController@delete');

//Nim
Route::get('/admin/nim', 'Admin\NimController@read');
Route::get('/admin/nim/add', 'Admin\NimController@add');
Route::post('/admin/nim/create', 'Admin\NimController@create');
Route::get('/admin/nim/edit/{id}', 'Admin\NimController@edit');
Route::post('/admin/nim/update/{id}', 'Admin\NimController@update');
Route::get('/admin/nim/delete/{id}', 'Admin\NimController@delete');

//Nama
Route::get('/admin/nama', 'Admin\NamaController@read');
Route::get('/admin/nama/add', 'Admin\NamaController@add');
Route::post('/admin/nama/create', 'Admin\NamaController@create');
Route::get('/admin/nama/edit/{id}', 'Admin\NamaController@edit');
Route::post('/admin/nama/update/{id}', 'Admin\NamaController@update');
Route::get('/admin/nama/delete/{id}', 'Admin\NamaController@delete');

//Universitas
Route::get('/admin/universitas', 'Admin\UniversitasController@read');
Route::get('/admin/universitas/add', 'Admin\UniversitasController@add');
Route::post('/admin/universitas/create', 'Admin\UniversitasController@create');
Route::get('/admin/universitas/edit/{id}', 'Admin\UniversitasController@edit');
Route::post('/admin/universitas/update/{id}', 'Admin\UniversitasController@update');
Route::get('/admin/universitas/delete/{id}', 'Admin\UniversitasController@delete');

//Fak
Route::get('/admin/fak', 'Admin\FakController@read');
Route::get('/admin/fak/add', 'Admin\FakController@add');
Route::post('/admin/fak/create', 'Admin\FakController@create');
Route::get('/admin/fak/edit/{id}', 'Admin\FakController@edit');
Route::post('/admin/fak/update/{id}', 'Admin\FakController@update');
Route::get('/admin/fak/delete/{id}', 'Admin\FakController@delete');

//Analys
Route::get('/admin/opd',[opdcontroller::class, 'index'])->name('opd');
Route::get('/admin/tambahopd',[opdcontroller::class, 'tambahopd'])->name('tambahopd');
Route::post('/admin/insertdataopd',[opdcontroller::class, 'insertdataopd'])->name('insertdataopd');
Route::get('/admin/tampilkandataopd/{id} ',[opdcontroller::class, 'tampilkandataopd'])->name('tampilkandataopd');
Route::post('/admin/updatedataopd/{id} ',[opdcontroller::class, 'updatedataopd'])->name('updatedataopd');
Route::get('/admin/deleteopd/{id} ',[opdcontroller::class, 'deleteopd'])->name('deleteopd');

//Analys
Route::get('/admin/analys',[Analyscontroller::class, 'index'])->name('analys');
Route::get('/admin/tambahanalys',[Analyscontroller::class, 'tambahanalys'])->name('tambahanalys');
Route::post('/admin/insertdataanalys',[Analyscontroller::class, 'insertdataanalys'])->name('insertdataanalys');
Route::get('/admin/tampilkandataanalys/{id} ',[Analyscontroller::class, 'tampilkandataanalys'])->name('tampilkandataanalys');
Route::post('/admin/updatedataanalys/{id} ',[Analyscontroller::class, 'updatedataanalys'])->name('updatedataanalys');
Route::get('/admin/deleteanalys/{id} ',[Analyscontroller::class, 'deleteanalys'])->name('deleteanalys');

//Programmer
Route::get('/admin/programmer',[Programmercontroller::class, 'index'])->name('programmer');
Route::get('/admin/tambahprogrammer',[Programmercontroller::class, 'tambahprogrammer'])->name('tambahprogrammer');
Route::post('/admin/insertdataprogrammer',[Programmercontroller::class, 'insertdataprogrammer'])->name('insertdataprogrammer');
Route::get('/admin/tampilkandataprogrammer/{id} ',[Programmercontroller::class, 'tampilkandataprogrammer'])->name('tampilkandataprogrammer');
Route::post('/admin/updatedataprogrammer/{id} ',[Programmercontroller::class, 'updatedataprogrammer'])->name('updatedataprogrammer');
Route::get('/admin/deleteprogrammer/{id} ',[Programmercontroller::class, 'deleteprogrammer'])->name('deleteprogrammer');

//pimpinan
Route::get('/admin/pimpinan',[Pimpinancontroller::class, 'index'])->name('pimpinan');
Route::get('/admin/tambahpimpinan',[Pimpinancontroller::class, 'tambahpimpinan'])->name('tambahpimpinan');
Route::post('/admin/insertdatapimpinan',[Pimpinancontroller::class, 'insertdatapimpinan'])->name('insertdatapimpinan');
Route::get('/admin/tampilkandatapimpinan/{id} ',[Pimpinancontroller::class, 'tampilkandatapimpinan'])->name('tampilkandatapimpinan');
Route::post('/admin/updatedatapimpinan/{id} ',[Pimpinancontroller::class, 'updatedatapimpinan'])->name('updatedatapimpinan');
Route::get('/admin/deletepimpinan/{id} ',[Pimpinancontroller::class, 'deletepimpinan'])->name('deletepimpinan');

//Permintaan
Route::get('/admin/permintaan',[Permintaancontroller::class, 'index'])->name('permintaan');
Route::get('/admin/tambahpermintaan',[Permintaancontroller::class, 'tambahpermintaan'])->name('tambahpermintaan');
Route::post('/admin/insertdatapermintaan',[Permintaancontroller::class, 'insertdatapermintaan'])->name('insertdatapermintaan');
Route::get('/admin/tampilkandatapermintaan/{id} ',[Permintaancontroller::class, 'tampilkandatapermintaan'])->name('tampilkandatapermintaan');
Route::post('/admin/updatedatapermintaan/{id} ',[Permintaancontroller::class, 'updatedatapermintaan'])->name('updatedatapermintaan');
Route::get('/admin/deletepermintaan/{id} ',[Permintaancontroller::class, 'deletepermintaan'])->name('deletepermintaan');
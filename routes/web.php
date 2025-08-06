<?php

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

Route::get('/', function () {
    return view('index');
});

Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
//Aqui habilitaremos esa vista que hemos creado en el controlador
//añadimos una ruta para el admin luego agregamos el AdminController, tambien el nombre que es admin.index y por ultimo la autenticacion con middleware.
Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index')->middleware('auth');

Route::get('/admin/users', [App\Http\Controllers\UserController::class, 'index'])->name('admin.users.index')->middleware('auth', 'can:admin.users.index');
//el metodo get es para mostrar los datos
Route::get('/admin/users/create', [App\Http\Controllers\UserController::class, 'create'])->name('admin.users.create')->middleware('auth', 'can:admin.users.create');
//el metodo post es para crear un nuevo usuario
Route::post('/admin/users/create', [App\Http\Controllers\UserController::class, 'store'])->name('admin.users.store')->middleware('auth', 'can:admin.users.store');
Route::get('/admin/users/{id}', [App\Http\Controllers\UserController::class, 'show'])->name('admin.users.show')->middleware('auth', 'can:admin.users.show');
//editar un usuario
Route::get('/admin/users/{id}/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('admin.users.edit')->middleware('auth', 'can:admin.users.edit');
//put sirve para actualizar una nueva ruta
Route::put('/admin/users/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('admin.users.update')->middleware('auth', 'can:admin.users.update');
//eliminar un usuario
Route::get('/admin/users/{id}/confirm-delete', [App\Http\Controllers\UserController::class, 'confirmDelete'])->name('admin.users.confirmDelete')->middleware('auth', 'can:admin.users.confirmDelete');
Route::delete('/admin/users/{id}', [App\Http\Controllers\UserController::class, 'destroy'])->name('admin.users.destroy')->middleware('auth', 'can:admin.users.destroy');

//rutas de la recepcion
Route::get('/admin/reception', [App\Http\Controllers\ReceptionController::class, 'index'])->name('admin.reception.index')->middleware('auth', 'can:admin.reception.index');
Route::get('/admin/reception/create', [App\Http\Controllers\ReceptionController::class, 'create'])->name('admin.reception.create')->middleware('auth', 'can:admin.reception.create');
Route::post('/admin/reception/create', [App\Http\Controllers\ReceptionController::class, 'store'])->name('admin.reception.store')->middleware('auth', 'can:admin.reception.store');
Route::get('/admin/reception/{id}', [App\Http\Controllers\ReceptionController::class, 'show'])->name('admin.reception.show')->middleware('auth', 'can:admin.reception.show');
Route::get('/admin/reception/{id}/edit', [App\Http\Controllers\ReceptionController::class, 'edit'])->name('admin.reception.edit')->middleware('auth', 'can:admin.reception.edit');
Route::put('/admin/reception/{id}', [App\Http\Controllers\ReceptionController::class, 'update'])->name('admin.reception.update')->middleware('auth', 'can:admin.reception.update');
Route::get('/admin/reception/{id}/confirm-delete', [App\Http\Controllers\ReceptionController::class, 'confirmDelete'])->name('admin.reception.confirmDelete')->middleware('auth', 'can:admin.reception.confirmDelete');
Route::delete('/admin/reception/{id}', [App\Http\Controllers\ReceptionController::class, 'destroy'])->name('admin.reception.destroy')->middleware('auth', 'can:admin.reception.destroy');

//rutas de las clases
Route::get('admin/clases', [App\Http\Controllers\ClassesController::class, 'obtener'])->name('admin.clases.index')->middleware('auth', 'can:admin.clases.index');
Route::get('/admin/clases/create', [App\Http\Controllers\ClassesController::class, 'create'])->name('admin.clases.create')->middleware('auth', 'can:admin.clases.create');
Route::post('/admin/clases/create', [App\Http\Controllers\ClassesController::class, 'store'])->name('admin.clases.store')->middleware('auth', 'can:admin.clases.store');
Route::get('/admin/clases/{id}/edit', [App\Http\Controllers\ClassesController::class, 'edit'])->name('admin.clases.edit')->middleware('auth', 'can:admin.clases.edit');
Route::put('/admin/clases/{id}', [App\Http\Controllers\ClassesController::class, 'update'])->name('admin.clases.update')->middleware('auth', 'can:admin.clases.update');
Route::get('/admin/clases/{id}/confirm-delete', [App\Http\Controllers\ClassesController::class, 'confirmDelete'])->name('admin.clases.confirmDelete')->middleware('auth', 'can:admin.clases.confirmDelete');
Route::delete('/admin/clases/{id}', [App\Http\Controllers\ClassesController::class, 'destroy'])->name('admin.clases.destroy')->middleware('auth', 'can:admin.clases.destroy');

//rutas de los miembros

Route::get('/admin/members', [App\Http\Controllers\MembersController::class, 'index'])->name('admin.members.index')->middleware('auth', 'can:admin.members.index');
Route::get('/admin/members/create', [App\Http\Controllers\MembersController::class, 'create'])->name('admin.members.create')->middleware('auth', 'can:admin.members.create');
Route::post('/admin/members/create', [App\Http\Controllers\MembersController::class, 'store'])->name('admin.members.store')->middleware('auth', 'can:admin.members.store');
Route::get('/admin/members/{id}/edit', [App\Http\Controllers\MembersController::class, 'edit'])->name('admin.members.edit')->middleware('auth', 'can:admin.members.edit');
Route::put('/admin/members/{id}', [App\Http\Controllers\MembersController::class, 'update'])->name('admin.members.update')->middleware('auth', 'can:admin.members.update');
Route::get('/admin/members/{id}/confirm-delete', [App\Http\Controllers\MembersController::class, 'confirmDelete'])->name('admin.members.confirmDelete')->middleware('auth', 'can:admin.members.confirmDelete');
Route::delete('/admin/members/{id}', [App\Http\Controllers\MembersController::class, 'destroy'])->name('admin.members.destroy')->middleware('auth', 'can:admin.members.destroy');

//admin audit logs
Route::get('admin/audit-logs', [App\Http\Controllers\AuditLogsController::class, 'index'])->name('admin.audit_logs.index')->middleware('auth', 'can:admin.audit_logs.index');


///Vistas del cliente
Route::get('/index', [App\Http\Controllers\SesionController::class, 'index'])->name('index.user')->middleware('auth', 'can:index.user');
Route::get('/clases', [App\Http\Controllers\ClassesController::class, 'index'])->name('clases.index')->middleware('auth', 'can:clases.index');
Route::get('/mis-clases', [App\Http\Controllers\ClassesController::class, 'index'])->name('mis.clases')->middleware('auth', 'can:mis.clases');
Route::get('/membresia', [App\Http\Controllers\SesionController::class, 'vista'])->name('index')->middleware('auth', 'can:index');

// routes/web.php
Route::post('/inscribirse', [App\Http\Controllers\ClassesController::class, 'inscribirse'])->name('clase.inscribirse')->middleware('auth', 'can:clase.inscribirse');
Route::delete('/cancelar-inscripcion', [App\Http\Controllers\ClassesController::class, 'cancelar'])->name('clase.cancelar')->middleware('auth', 'can:clase.cancelar');

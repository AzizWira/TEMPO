<?php
use App\Http\Controllers\{AuthController, EmployeeController, SupervisorController};
use Illuminate\Support\Facades\Route;
Route::view('/', 'welcome')->name('welcome');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware(['auth', 'role:employee'])->controller(EmployeeController::class)->group(function () {
    Route::get('/beranda', 'home')->name('home');
    Route::get('/edukasi', 'education')->name('education');
    Route::get('/edukasi/{lesson}', 'lesson')->whereNumber('lesson')->name('lesson');
    Route::post('/edukasi/{lesson}', 'completeLesson')->whereNumber('lesson');
    Route::get('/target', 'target')->name('target'); Route::post('/target', 'saveTarget');
    Route::get('/pengingat', 'reminder')->name('reminder'); Route::post('/pengingat', 'saveChecklist');
    Route::get('/progres', 'progress')->name('progress');
    Route::get('/evaluasi', [EmployeeController::class, 'reflection'])->name('reflection'); Route::post('/evaluasi', 'saveReflection');
    Route::get('/rencana', 'plan')->name('plan'); Route::post('/rencana', 'savePlan');
    Route::get('/profil', 'profile')->name('profile'); Route::post('/profil', 'saveProfile');
});
Route::middleware(['auth', 'role:supervisor'])->controller(SupervisorController::class)->group(function () {
    Route::get('/supervisor', 'index')->name('supervisor');
    Route::get('/supervisor/karyawan/{user}', 'show')->name('employee.detail');
});

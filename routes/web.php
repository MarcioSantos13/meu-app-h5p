<?php

use Aditya\LaravelH5P\Http\Controllers\AjaxController;
use Aditya\LaravelH5P\Http\Controllers\H5pEditorChunkUploadController;
use Aditya\LaravelH5P\Http\Controllers\LibraryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\H5PContentController;
use Illuminate\Support\Facades\Route;

// Rotas públicas
Route::get('/', function () {
    return redirect()->route('login');
});

// Rotas de autenticação
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Rotas protegidas (autenticação necessária)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // H5P - CRUD personalizado
    Route::get('/h5p/library', [LibraryController::class, 'index'])->name('h5p.library.index');
    Route::get('/h5p/library/show/{id}', [LibraryController::class, 'show'])->name('h5p.library.show');
    Route::post('/h5p/library/store', [LibraryController::class, 'store'])->name('h5p.library.store');
    Route::delete('/h5p/library/destroy', [LibraryController::class, 'destroy'])->name('h5p.library.destroy');
    Route::get('/h5p/library/restrict', [LibraryController::class, 'restrict'])->name('h5p.library.restrict');
    Route::post('/h5p/library/clear', [LibraryController::class, 'clear'])->name('h5p.library.clear');

    Route::get('/h5p', [H5PContentController::class, 'index'])->name('h5p.index');
    Route::get('/h5p/create', [H5PContentController::class, 'create'])->name('h5p.create');
    Route::post('/h5p', [H5PContentController::class, 'store'])->name('h5p.store');
    Route::get('/h5p/{id}', [H5PContentController::class, 'show'])->name('h5p.view');
    Route::get('/h5p/{id}/edit', [H5PContentController::class, 'edit'])->name('h5p.edit');
    Route::put('/h5p/{id}', [H5PContentController::class, 'update'])->name('h5p.update');
    Route::delete('/h5p/{id}', [H5PContentController::class, 'destroy'])->name('h5p.delete');
});

// H5P AJAX (rate limited para proteção)
Route::middleware('throttle:h5p-ajax')->group(function () {
    Route::match(['GET', 'POST'], '/ajax/libraries', [AjaxController::class, 'libraries'])->name('h5p.ajax.libraries');
    Route::get('/ajax', [AjaxController::class, '__invoke'])->name('h5p.ajax');
    Route::get('/ajax/single-libraries', [AjaxController::class, 'singleLibrary'])->name('h5p.ajax.single-libraries');
    Route::match(['GET', 'POST'], '/ajax/content-type-cache', [AjaxController::class, 'contentTypeCache'])->name('h5p.ajax.content-type-cache');
    Route::match(['GET', 'POST'], '/ajax/content-hub-metadata-cache', [AjaxController::class, 'contentHubMetadataCache'])->name('h5p.ajax.content-hub-metadata-cache');
    Route::post('/ajax/library-install', [AjaxController::class, 'libraryInstall'])->name('h5p.ajax.library-install');
    Route::post('/ajax/library-upload', [AjaxController::class, 'libraryUpload'])->name('h5p.ajax.library-upload');
    Route::post('/ajax/rebuild-cache', [AjaxController::class, 'rebuildCache'])->name('h5p.ajax.rebuild-cache');
    Route::post('/ajax/files', [AjaxController::class, 'files'])->name('h5p.ajax.files');
    Route::get('/ajax/finish', [AjaxController::class, 'finish'])->name('h5p.ajax.finish');
    Route::match(['get', 'post'], '/ajax/content-user-data', [AjaxController::class, 'contentUserData'])->name('h5p.ajax.content-user-data');
    Route::post('/ajax/files/chunk', [H5pEditorChunkUploadController::class, 'storeChunk'])->name('h5p.ajax.files.chunk');
    Route::post('/ajax/files/chunk-assemble', [H5pEditorChunkUploadController::class, 'assemble'])->name('h5p.ajax.files.chunk-assemble');
});

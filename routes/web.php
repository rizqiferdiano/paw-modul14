<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate'])->middleware('guest');

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/profile', ProfileController::class)->name('profile');
    Route::resource('employees', EmployeeController::class);
    Route::get('download-file/{employeeId}', [EmployeeController::class, 'downloadFile'])->name('employees.downloadFile');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Bab 5: Disk local dan public
    Route::get('/local-disk', function() {
        Storage::disk('local')->put('local-example.txt', 'This is local example content');
        return Storage::disk('local')->path('local-example.txt');
    });

    Route::get('/public-disk', function() {
        Storage::disk('public')->put('public-example.txt', 'This is public example content');
        return Storage::disk('public')->url('public-example.txt');
    });

    // Bab 6: Membaca dan mengunduh file
    Route::get('/retrieve-local-file', function() {
        if (Storage::disk('local')->exists('local-example.txt')) {
            $contents = Storage::disk('local')->get('local-example.txt');
        } else {
            $contents = 'File does not exist';
        }
        return $contents;
    });

    Route::get('/retrieve-public-file', function() {
        if (Storage::disk('public')->exists('public-example.txt')) {
            $contents = Storage::disk('public')->get('public-example.txt');
        } else {
            $contents = 'File does not exist';
        }
        return $contents;
    });

    Route::get('/download-local-file', function() {
        return Storage::disk('local')->download('local-example.txt', 'local-file.txt');
    });

    Route::get('/download-public-file', function() {
        return Storage::disk('public')->download('public-example.txt', 'public-file.txt');
    });

    Route::get('/file-url', function() {
        return Storage::disk('public')->url('public-example.txt');
    });

    Route::get('/file-size', function() {
        return Storage::disk('local')->size('local-example.txt');
    });

    Route::get('/file-path', function() {
        return Storage::disk('local')->path('local-example.txt');
    });

    Route::get('/upload-example', function() {
        return view('upload_example', ['pageTitle' => 'Upload Example']);
    });

    Route::post('/upload-example', function (Request $request) {
        $path = $request->file('avatar')->store('avatars', 'public');
        return Storage::disk('public')->url($path);
    })->name('upload-example');

    Route::get('/delete-local-file', function() {
        Storage::disk('local')->delete('local-example.txt');
        return 'Deleted';
    });

    Route::get('/delete-public-file', function() {
        Storage::disk('public')->delete('public-example.txt');
        return 'Deleted';
    });
});
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::post('borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook']);
Route::get('borrowings/overdue/list', [BorrowingController::class, 'overDue']);
Route::get('statistics', function () {
    return response()->json([
        'total_books' => \App\Models\Book::count(),
        'total_author' => \App\Models\Author::count(),
        'total_members' => \App\Models\Member::count(),
        'books_borrowed' => \App\Models\Borrowing::where('status', 'borrowed')->count(),
        'overdue_borrowings' => \App\Models\Borrowing::where('status', 'overdue')->count(),
    ]);
});

//Authectication Routes
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Models\Borrowing;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Types\Relations\Role;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//Authectication Routes
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', [AuthController::class, 'user'])->name('user');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');


    Route::apiResource('authors', AuthorController::class);
    Route::apiResource('books', BookController::class);
    Route::apiResource('members', MemberController::class);
    Route::apiResource('borrowings', BorrowingController::class)->only(['index', 'store', 'show']);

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
});

<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home', [
    'bookCount' => Book::count(),
    'memberCount' => Member::count(),
]))->name('home');

Route::view('/about', 'about')->name('about');

Route::resource('books', BookController::class);
Route::resource('members', MemberController::class)->only(['index', 'create', 'store']);

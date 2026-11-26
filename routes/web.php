<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Models\BookstoreBook;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $authors = User::with('publishedBooks')->where('is_admin', false)->take(50)->get();

    return view('welcome', compact('authors'));
});

Route::get('/services', function () {
    return view('services');
})->name('services');
Route::get('/bookstore', function () {
    $dbBooks = BookstoreBook::latest()->get();

    return view('bookstore', compact('dbBooks'));
})->name('bookstore');
Route::get('/pressroom', function () {
    return view('pressroom');
})->name('pressroom');
Route::get('/pressroom/article/{id}', function ($id) {
    return view('pressroom-article', ['id' => $id]);
})->name('pressroom.article');
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy-policy');
Route::get('/terms-and-conditions', function () {
    return view('terms-and-conditions');
})->name('terms-and-conditions');
Route::get('/refund-policy', function () {
    return view('refund-policy');
})->name('refund-policy');
Route::get('/cookie-policy', function () {
    return view('cookie-policy');
})->name('cookie-policy');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::patch('/admin/users/{user}', [AdminController::class, 'updateUserDashboard'])->name('admin.users.update-dashboard');
    Route::patch('/admin/users/{user}/password', [AdminController::class, 'updateUserPassword'])->name('admin.users.update-password');
    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');

    // Royalty Report Routes
    Route::post('/admin/users/{user}/royalty-reports', [AdminController::class, 'uploadRoyaltyReport'])->name('admin.users.royalty-reports.store');
    Route::get('/royalty-reports/{royaltyReport}/view', [AdminController::class, 'viewRoyaltyReport'])->name('royalty-reports.view');
    Route::get('/royalty-reports/{royaltyReport}/download', [AdminController::class, 'downloadRoyaltyReport'])->name('royalty-reports.download');
    Route::delete('/admin/royalty-reports/{royaltyReport}', [AdminController::class, 'deleteRoyaltyReport'])->name('admin.royalty-reports.delete');

    // Published Books Routes
    Route::post('/admin/users/{user}/published-books', [AdminController::class, 'storePublishedBook'])->name('admin.users.published-books.store');
    Route::delete('/admin/published-books/{publishedBook}', [AdminController::class, 'deletePublishedBook'])->name('admin.published-books.delete');

    // Bookstore Catalog Admin Routes
    Route::post('/admin/bookstore-books', [AdminController::class, 'storeBookstoreBook'])->name('admin.bookstore-books.store');
    Route::put('/admin/bookstore-books/{book}', [AdminController::class, 'updateBookstoreBook'])->name('admin.bookstore-books.update');
    Route::delete('/admin/bookstore-books/{book}', [AdminController::class, 'deleteBookstoreBook'])->name('admin.bookstore-books.delete');

    // Quarterly Royalties Admin Routes
    Route::post('/admin/users/{user}/quarterly-royalties', [AdminController::class, 'storeQuarterlyRoyalties'])->name('admin.users.quarterly-royalties.store');
    Route::get('/admin/users/{user}/quarterly-royalties', [AdminController::class, 'getQuarterlyRoyalties'])->name('admin.users.quarterly-royalties.get');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

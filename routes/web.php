<?php

use App\Http\Controllers\ProfileController;
use App\Models\Book;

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
    // Ambil buku, urutkan dari yang terbaru,
    // 'with('category')' => Eager Loading agar tidak N+1 query
    // 'paginate(9)' => 9 buku per halaman
    $books = Book::with('category')->latest()->paginate(9);

    // Kirim variabel $books ke view 'welcome'
    return view('welcome', ['books' => $books]);
});

Route::get('/dashboard', function () {
    return view('dashboard'); // Ini view dashboard bawaan Breeze
})->middleware(['auth', 'verified', 'role:member'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:superadmin,librarian'])->prefix('admin')->name('admin.')->group(function () {

    // Route /admin/dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); // Ini view admin yg baru kita buat
    })->name('dashboard');

    // Nanti: Rute CRUD Buku (admin.books.index, admin.books.create) akan diletakkan di sini

});

require __DIR__.'/auth.php';

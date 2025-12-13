<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

// Home page (index)
Route::get('/', [PostController::class, 'index'])->name('posts.index');

// Create / Store
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');

// Route لمسح كل البيانات وإعادة ID
Route::delete('/posts/truncate', [PostController::class, 'truncate'])->name('posts.truncate');

// Resource route يغطي باقي CRUD (edit, update, destroy, show, index)
Route::resource('posts', PostController::class);
?>
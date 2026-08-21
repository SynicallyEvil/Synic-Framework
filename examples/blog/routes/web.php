<?php
// Copy these ideas into the application's routes/web.php.
$router->get('/posts', [App\Controllers\PostController::class, 'index'])->name('posts.index');
$router->get('/posts/{id}', [App\Controllers\PostController::class, 'show'])->name('posts.show');
$router->post('/posts', [App\Controllers\PostController::class, 'store'])->middleware(['session','csrf','auth'])->name('posts.store');

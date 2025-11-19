<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Core/helpers.php';

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\AdminController;

// iniciar sesion para toda la app si no esta iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// crear instancia del router
$router = new Router();

// rutas
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);

$router->get('/create-account', [AuthController::class, 'createAccountForm']);
$router->post('/create-account', [AuthController::class, 'createAccount']);

$router->get('/logout', [AuthController::class, 'logout']);

$router->get('/dashboard', [AuthController::class, 'dashboard']);
$router->get('/profile', [AuthController::class, 'profile']);
$router->get('/settings', [AuthController::class, 'settings']);

$router->post('/settings', [AuthController::class, 'updateSettings']);
$router->post('/settings/password', [AuthController::class, 'updatePassword']);

$router->post('/settings/delete-account', [AuthController::class, 'deleteAccount']);

$router->get('/me/library', [AuthController::class, 'library']);
$router->get('/me/stories', [AuthController::class, 'stories']);
$router->get('/me/stats', [AuthController::class, 'stats']);
$router->get('/new-story', [AuthController::class, 'newStory']);

$router->post('/new-story', [AuthController::class, 'createStory']);

$router->get('/edit-story', [AuthController::class, 'editStoryForm']);
$router->post('/edit-story', [AuthController::class, 'updateStory']);

$router->get('/story', [AuthController::class, 'viewStory']);

// sube la imagen de la portada del articulo
$router->post('/upload-cover', [AuthController::class, 'uploadCoverImage']);

$router->post('/delete-story', [AuthController::class, 'deleteStory']);

$router->post('/follow', [AuthController::class, 'followUser']);
$router->post('/unfollow', [AuthController::class, 'unfollowUser']);

$router->post('/library/save', [AuthController::class, 'saveToLibrary']);
$router->post('/library/remove', [AuthController::class, 'removeFromLibrary']);

$router->get('/search-users', [AuthController::class, 'searchUsers']);
// busqueda de usuarios API JSON para autocompletado
$router->get('/api/search-users', [AuthController::class, 'searchUsersApi']);

$router->get('/search-stories', [AuthController::class, 'searchStories']);

$router->get('/user', [AuthController::class, 'publicProfile']);

// rutad de administracion
$router->get('/admin/dashboard', [AdminController::class, 'dashboard']);
$router->get('/admin/users', [AdminController::class, 'users']);
$router->get('/admin/stories', [AdminController::class, 'stories']);

// CRUD usuarios
$router->post('/admin/users/create', [AdminController::class, 'createUser']);
$router->post('/admin/users/update', [AdminController::class, 'updateUser']);
$router->post('/admin/users/delete', [AdminController::class, 'deleteUser']);
$router->post('/admin/users/restore', [AdminController::class, 'restoreUser']);

// CRUD articulos
$router->post('/admin/stories/delete', [AdminController::class, 'deleteStory']);
$router->post('/admin/stories/restore', [AdminController::class, 'restoreStory']);
$router->post('/admin/stories/change-status', [AdminController::class, 'changeStoryStatus']);

// despachar la ruta solicitada
$router->dispatch();

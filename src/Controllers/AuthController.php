<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Story;
use App\Models\Follow;

// maneja las rutas relacionadas con la autenticacion
class AuthController
{
    public function loginForm()
    {
        no_cache();
        if (isset($_SESSION['user'])) {
            redirect('/dashboard');
        }
        require_once __DIR__ . '/../Views/login.php';
    }

    

    public function login()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            json_response(false, 'Por favor, completa todos los campos', [], 400);
        }

        $user = User::encontrarPorEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            json_response(false, 'Correo o contraseña incorrectos', [], 401);
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email']
        ];

        json_response(true, 'Login exitoso', [
            'redirect' => url('/dashboard'),
            'user' => [
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ], 200);
    }

        // muestra el dashboard del usuario
        // solo accesible si el usuario está autenticado
    public function dashboard()
    {
        no_cache();
        if (!isset($_SESSION['user'])) {
            redirect('/login');
        }

        $user = $_SESSION['user'];
		$userId = (int)$user['id'];
		
		$followersCount = Follow::countFollowers($userId);
		$followingCount = Follow::countFollowing($userId);
		$storyCounts = Story::countsByStatus($userId);
		$libraryCount = Story::countLibraryStories($userId);
		
		$recentStories = array_slice(Story::findByAuthor($userId), 0, 3);
		
		$draftStories = array_slice(Story::findByAuthor($userId, 'draft'), 0, 2);

        require_once __DIR__ . '/../Views/dashboard.php';
    }

    public function logout()
    {
        session_destroy();
        redirect('/login');
    }

    public function profile()
    {
        no_cache();
        if (!isset($_SESSION['user'])) {
            redirect('/login');
        }

		$user = $_SESSION['user'];
		$userId = (int)$user['id'];
		
		$followersCount = Follow::countFollowers($userId);
		$followingCount = Follow::countFollowing($userId);
		
		$storyCounts = Story::countsByStatus($userId);
		
		$libraryCount = Story::countLibraryStories($userId);
		
		$publishedStories = Story::findByAuthor($userId, 'published');
		
		$draftStories = array_slice(Story::findByAuthor($userId, 'draft'), 0, 3);
		
        require_once __DIR__ . '/../Views/profile.php';
    }

    public function settings()
    {
        no_cache();
        if (!isset($_SESSION['user'])) {
            redirect('/login');
        }

        $user = $_SESSION['user'];
        require_once __DIR__ . '/../Views/settings.php';
    }

    public function updateSettings()
    {
        if (!isset($_SESSION['user'])) {
            json_response(false, 'No autenticado', [], 401);
        }

        $userSession = $_SESSION['user'];
        $userId = (int)($userSession['id'] ?? 0);

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($name === '' || $email === '') {
            json_response(false, 'Nombre y correo son obligatorios', [], 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            json_response(false, 'El correo electrónico no es valido', [], 400);
        }

            // Verificar conflicto de email con otros usuarios
        if (User::emailInUseByOther($email, $userId)) {
            json_response(false, 'Este correo ya está en uso por otra cuenta', [], 409);
        }

        $ok = User::actualizarPerfil($userId, $name, $email);
        if (!$ok) {
            json_response(false, 'No fue posible actualizar el perfil', [], 500);
        }

        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['email'] = $email;

        json_response(true, 'Perfil actualizado', [
            'user' => [
                'id' => $userId,
                'name' => $name,
                'email' => $email,
            ]
        ], 200);
    }

    public function updatePassword()
    {
        if (!isset($_SESSION['user'])) {
            json_response(false, 'No autenticado', [], 401);
        }

        $userId = (int)($_SESSION['user']['id'] ?? 0);

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            json_response(false, 'Todos los campos son obligatorios', [], 400);
        }

        if ($newPassword !== $confirmPassword) {
            json_response(false, 'Las contraseñas nuevas no coinciden', [], 400);
        }

        if (strlen($newPassword) < 8) {
            json_response(false, 'La nueva contraseña debe tener al menos 8 caracteres', [], 400);
        }

        $userDb = User::encontrarPorId($userId);
        if (!$userDb) {
            json_response(false, 'Usuario no encontrado', [], 404);
        }

        if (!password_verify($currentPassword, $userDb['password'])) {
            json_response(false, 'La contraseña actual es incorrecta', [], 400);
        }

        $hashed = password_hash($newPassword, PASSWORD_BCRYPT);
        $ok = User::actualizarPassword($userId, $hashed);
        if (!$ok) {
            json_response(false, 'No fue posible actualizar la contraseña', [], 500);
        }

        json_response(true, 'Contraseña actualizada correctamente');
    }

    public function deleteAccount()
    {
        if (!isset($_SESSION['user'])) {
            json_response(false, 'No autenticado', [], 401);
        }

        $userId = (int)($_SESSION['user']['id'] ?? 0);
        if ($userId <= 0) {
            json_response(false, 'Usuario inválido', [], 400);
        }

        $ok = User::softDelete($userId);
        if (!$ok) {
            json_response(false, 'No fue posible eliminar la cuenta', [], 500);
        }

        session_destroy();
        json_response(true, 'Cuenta eliminada', ['redirect' => url('/login')]);
    }

    public function library()
    {
        no_cache();
        if (!isset($_SESSION['user'])) {
            redirect('/login');
        }

        $user = $_SESSION['user'];
		$userId = (int)($user['id'] ?? 0);
		
		$orderBy = $_GET['order'] ?? 'date';
		
		$stories = Story::getLibraryStories($userId, $orderBy);
		$totalCount = Story::countLibraryStories($userId);
		
        require_once __DIR__ . '/../Views/library.php';
    }

	public function saveToLibrary()
	{
		if (!isset($_SESSION['user'])) {
			json_response(false, 'No autenticado', [], 401);
		}

		$userId = (int)($_SESSION['user']['id'] ?? 0);
		$storyId = (int)($_POST['story_id'] ?? 0);

		if ($storyId <= 0) {
			json_response(false, 'ID de artículo inválido', [], 400);
		}

		$ok = Story::saveToLibrary($userId, $storyId);

		if (!$ok) {
			json_response(false, 'No fue posible guardar el artículo', [], 500);
		}

		json_response(true, 'Artículo guardado en tu biblioteca', [], 200);
	}

	public function removeFromLibrary()
	{
		if (!isset($_SESSION['user'])) {
			json_response(false, 'No autenticado', [], 401);
		}

		$userId = (int)($_SESSION['user']['id'] ?? 0);
		$storyId = (int)($_POST['story_id'] ?? 0);

		if ($storyId <= 0) {
			json_response(false, 'ID de artículo inválido', [], 400);
		}

		$ok = Story::removeFromLibrary($userId, $storyId);

		if (!$ok) {
			json_response(false, 'No fue posible eliminar el artículo de tu biblioteca', [], 500);
		}

		json_response(true, 'Artículo eliminado de tu biblioteca', [], 200);
	}

    public function stories()
    {
        no_cache();
        if (!isset($_SESSION['user'])) {
            redirect('/login');
        }

		$user = $_SESSION['user'];
		$status = $_GET['status'] ?? null;
		$authorId = (int)($user['id'] ?? 0);

		$stories = Story::findByAuthor($authorId, $status);
		$counts = Story::countsByStatus($authorId);
		$currentStatus = $status;

        require_once __DIR__ . '/../Views/stories.php';
    }

    public function stats()
    {
        no_cache();
        if (!isset($_SESSION['user'])) {
            redirect('/login');
        }

        $user = $_SESSION['user'];
        require_once __DIR__ . '/../Views/stats.php';
    }

    public function newStory()
    {
        no_cache();
        if (!isset($_SESSION['user'])) {
            redirect('/login');
        }

        $user = $_SESSION['user'];
        require_once __DIR__ . '/../Views/new-story.php';
    }

	public function editStoryForm()
	{
		no_cache();
		if (!isset($_SESSION['user'])) {
			redirect('/login');
		}

		$user = $_SESSION['user'];
		$authorId = (int)($user['id'] ?? 0);
		$id = (int)($_GET['id'] ?? 0);
		if ($id <= 0) {
			redirect('/me/stories');
		}

		$story = Story::findByIdForAuthor($id, $authorId);
		if (!$story) {
			redirect('/me/stories');
		}

		require_once __DIR__ . '/../Views/edit-story.php';
	}

	public function updateStory()
	{
		if (!isset($_SESSION['user'])) {
			json_response(false, 'No autenticado', [], 401);
		}

		$user = $_SESSION['user'];
		$authorId = (int)($user['id'] ?? 0);
		$id = (int)($_POST['id'] ?? 0);
		if ($id <= 0) {
			json_response(false, 'Artículo inválido', [], 400);
		}

		$title = trim($_POST['title'] ?? '');
		$summary = $_POST['summary'] ?? null;
		$content = $_POST['content'] ?? null;
		$coverUrl = $_POST['cover_url'] ?? null;
		$status = $_POST['status'] ?? 'draft';
		$visibility = $_POST['visibility'] ?? 'public';

		if ($title === '') {
			json_response(false, 'El título es obligatorio', [], 400);
		}

		$exists = Story::findByIdForAuthor($id, $authorId);
		if (!$exists) {
			json_response(false, 'No tienes permisos para editar este artículo', [], 403);
		}

		$ok = Story::updateStory($id, $authorId, [
			'title' => $title,
			'summary' => $summary,
			'content' => $content,
			'cover_url' => $coverUrl,
			'status' => $status,
			'visibility' => $visibility,
		]);

		if (!$ok) {
			json_response(false, 'No fue posible actualizar el artículo', [], 500);
		}

		json_response(true, 'Artículo actualizado', ['redirect' => url('/me/stories')], 200);
	}

	public function viewStory()
	{
		// no requiere estar autenticado para ver publicaciones publicas
		$viewerId = null;
		if (isset($_SESSION['user'])) {
			$viewerId = (int)($_SESSION['user']['id'] ?? 0);
		}

		$slug = trim($_GET['slug'] ?? '');
		if ($slug === '') {
			http_response_code(404);
			echo "Artículo no encontrado";
			return;
		}

		$story = Story::findBySlugForViewer($slug, $viewerId);
		if (!$story) {
			http_response_code(404);
			echo "Artículo no disponible";
			return;
		}

		$user = $_SESSION['user'] ?? null;
		$isFollowing = false;
		$isInLibrary = false;
		if ($user && isset($user['id'])) {
			$isFollowing = Follow::isFollowing((int)$user['id'], (int)$story['author_id']);
			$isInLibrary = Story::isInLibrary((int)$user['id'], (int)$story['id']);
		}
		require_once __DIR__ . '/../Views/show-story.php';
	}

    public function createStory()
	{
		if (!isset($_SESSION['user'])) {
			json_response(false, 'No autenticado', [], 401);
		}

		$userId = (int)($_SESSION['user']['id'] ?? 0);

		$title = trim($_POST['title'] ?? '');
		$summary = $_POST['summary'] ?? null;
		$content = $_POST['content'] ?? null;
		$coverUrl = $_POST['cover_url'] ?? null;
		$status = $_POST['status'] ?? 'draft';
		$visibility = $_POST['visibility'] ?? 'public';

		if ($title === '') {
			json_response(false, 'El título es obligatorio', [], 400);
		}

		$allowedStatus = ['draft', 'published', 'archived'];
		if (!in_array($status, $allowedStatus, true)) {
			$status = 'draft';
		}
		$allowedVisibility = ['public', 'followers', 'private'];
		if (!in_array($visibility, $allowedVisibility, true)) {
			$visibility = 'public';
		}

		$storyId = Story::create([
			'author_id' => $userId,
			'title' => $title,
			'summary' => $summary,
			'content' => $content,
			'cover_url' => $coverUrl,
			'status' => $status,
			'visibility' => $visibility
		]);

		if (!$storyId) {
			json_response(false, 'No fue posible crear el artículo', [], 500);
		}

		json_response(true, 'Artículo creado', [
			'id' => $storyId,
			'redirect' => url('/me/stories')
		], 201);
	}

    public function createAccountForm()
    {
        no_cache();
        if (isset($_SESSION['user'])) {
            redirect('/dashboard');
        }
        require_once __DIR__ . '/../Views/create-account.php'; 
    }

    public function createAccount()
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
            json_response(false, 'Por favor, completa todos los campos', [], 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            json_response(false, 'El correo electrónico no es valido', [], 400);
        }

        if ($password !== $confirmPassword) {
            json_response(false, 'Las contraseñas no coinciden', [], 400);
        }

        if (strlen($password) < 6) {
            json_response(false, 'La contraseña debe tener al menos 6 caracteres', [], 400);
        }

        $userId = User::crearUsuario($name, $email, $password);
        
        if (!$userId) {
            $existingUser = User::encontrarPorEmail($email);
            if ($existingUser) {
                json_response(false, 'Este correo electrónico ya está registrado', [], 409);
            }
            json_response(false, 'Error al crear la cuenta. Intenta de nuevo.', [], 500);
        }

        $user = User::encontrarPorEmail($email);
        
        if (!$user) {
            json_response(false, 'Cuenta creada pero no se pudo obtener la información del usuario', [], 500);
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email']
        ];

        json_response(true, 'Cuenta creada exitosamente', [
            'redirect' => url('/dashboard'),
            'user' => [
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ], 200);
    }

    public function uploadCoverImage()
    {
        if (!isset($_SESSION['user'])) {
            json_response(false, 'Debes iniciar sesión', [], 401);
        }

        if (!isset($_FILES['cover_image']) || $_FILES['cover_image']['error'] === UPLOAD_ERR_NO_FILE) {
            json_response(false, 'No se ha seleccionado ninguna imagen', [], 400);
        }

        $file = $_FILES['cover_image'];
        
        if ($file['error'] !== UPLOAD_ERR_OK) {
            json_response(false, 'Error al subir la imagen', [], 500);
        }

        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $allowedTypes)) {
            json_response(false, 'El archivo debe ser una imagen (JPG, PNG, GIF o WEBP)', [], 400);
        }

        $maxSize = 5 * 1024 * 1024; // 5MB
        if ($file['size'] > $maxSize) {
            json_response(false, 'La imagen no debe superar los 5MB', [], 400);
        }

        $uploadDir = __DIR__ . '/../../public/uploads/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = uniqid('cover_', true) . '.' . $extension;
        $filePath = $uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            json_response(false, 'Error al guardar la imagen', [], 500);
        }

        $imageUrl = url('/uploads/' . $fileName);
        json_response(true, 'Imagen subida correctamente', [
            'url' => $imageUrl,
            'filename' => $fileName
        ], 200);
    }

    public function deleteStory()
    {
        if (!isset($_SESSION['user'])) {
            json_response(false, 'Debes iniciar sesión', [], 401);
        }

        $storyId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $userId = (int)$_SESSION['user']['id'];

        if ($storyId <= 0) {
            json_response(false, 'ID de artículo inválido', [], 400);
        }

        $story = Story::findByIdForAuthor($storyId, $userId);
        if (!$story) {
            json_response(false, 'Artículo no encontrado o no tienes permisos', [], 404);
        }

        $success = Story::softDelete($storyId, $userId);
        
        if (!$success) {
            json_response(false, 'Error al eliminar el artículo', [], 500);
        }

        json_response(true, 'Artículo eliminado correctamente', [], 200);
    }

    public function searchUsersApi()
    {
        $query = trim($_GET['q'] ?? '');
        
        if (strlen($query) < 2) {
            json_response(true, 'Query demasiado corta', ['users' => []], 200);
        }

        $users = User::search($query, 10);
        
        $currentUserId = isset($_SESSION['user']) ? (int)$_SESSION['user']['id'] : 0;
        
        if ($currentUserId > 0) {
            foreach ($users as &$user) {
                $user['is_following'] = Follow::isFollowing($currentUserId, (int)$user['id']);
            }
        }

        json_response(true, '', ['users' => $users], 200);
    }

    public function searchUsers()
    {
        no_cache();
        if (!isset($_SESSION['user'])) {
            redirect('/login');
        }

        $user = $_SESSION['user'];
        $currentUserId = (int)$user['id'];
        $query = trim($_GET['q'] ?? '');
        
        $results = [];
        if (strlen($query) >= 2) {
            $results = User::search($query, 50);
            
            foreach ($results as &$result) {
                $targetId = (int)$result['id'];
                $result['is_following'] = Follow::isFollowing($currentUserId, $targetId);
                $result['is_self'] = ($targetId === $currentUserId);
            }
        }

        require_once __DIR__ . '/../Views/search-users.php';
    }

    public function publicProfile()
    {
        no_cache();
        
        $profileUserId = (int)($_GET['id'] ?? 0);
        
        if ($profileUserId <= 0) {
            http_response_code(404);
            echo "Usuario no encontrado";
            return;
        }

        $profileUser = User::getPublicProfile($profileUserId);
        
        if (!$profileUser) {
            http_response_code(404);
            echo "Usuario no encontrado";
            return;
        }

        $stories = Story::getPublicStoriesByAuthor($profileUserId, 20);
        $storiesCount = Story::countPublicStoriesByAuthor($profileUserId);

        $followersCount = Follow::countFollowers($profileUserId);
        $followingCount = Follow::countFollowing($profileUserId);

        $currentUserId = isset($_SESSION['user']) ? (int)$_SESSION['user']['id'] : 0;
        $isFollowing = false;
        $isSelf = false;

        if ($currentUserId > 0) {
            $isFollowing = Follow::isFollowing($currentUserId, $profileUserId);
            $isSelf = ($currentUserId === $profileUserId);
        }

        $user = $_SESSION['user'] ?? null;

        require_once __DIR__ . '/../Views/public-profile.php';
    }

	public function followUser()
	{
		if (!isset($_SESSION['user'])) {
			json_response(false, 'No autenticado', [], 401);
		}
		$followerId = (int)($_SESSION['user']['id'] ?? 0);
		$followedId = (int)($_POST['user_id'] ?? 0);
		if ($followedId <= 0 || $followerId <= 0 || $followerId === $followedId) {
			json_response(false, 'Solicitud inválida', [], 400);
		}
		$ok = Follow::follow($followerId, $followedId);
		if (!$ok) {
			json_response(false, 'No fue posible seguir al usuario', [], 500);
		}
		$followers = Follow::countFollowers($followedId);
		json_response(true, 'Ahora sigues a este usuario', ['followers' => $followers]);
	}

	public function unfollowUser()
	{
		if (!isset($_SESSION['user'])) {
			json_response(false, 'No autenticado', [], 401);
		}
		$followerId = (int)($_SESSION['user']['id'] ?? 0);
		$followedId = (int)($_POST['user_id'] ?? 0);
		if ($followedId <= 0 || $followerId <= 0 || $followerId === $followedId) {
			json_response(false, 'Solicitud inválida', [], 400);
		}
		$ok = Follow::unfollow($followerId, $followedId);
		if (!$ok) {
			json_response(false, 'No fue posible dejar de seguir', [], 500);
		}
		$followers = Follow::countFollowers($followedId);
		json_response(true, 'Has dejado de seguir a este usuario', ['followers' => $followers]);
	}

	public function searchStories()
	{
		no_cache();
		
		$searchText = trim($_GET['q'] ?? '');
		$visibility = $_GET['visibility'] ?? '';
		$authorId = isset($_GET['author']) ? (int)$_GET['author'] : null;
		
		$user = $_SESSION['user'] ?? null;
		$currentUserId = $user ? (int)$user['id'] : 0;
		
		$stories = Story::searchPublicStories($searchText, $visibility, $authorId);
		$totalResults = Story::countSearchResults($searchText, $visibility, $authorId);
		
		$authors = User::search('', 100);
		
		require_once __DIR__ . '/../Views/search-stories.php';
	}
}

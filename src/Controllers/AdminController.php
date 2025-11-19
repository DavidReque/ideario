<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Story;
use App\Core\Database;

// controlador del panel de administracion
// maneja CRUD de usuarios y articulos con permisos de administrador
class AdminController
{
	// verifica si el usuario actual es administrador
	// redirige al dashboard si no lo es
	private function requireAdmin()
	{
		if (!isset($_SESSION['user'])) {
			redirect('/login');
		}

		$userId = (int)$_SESSION['user']['id'];
		if (!User::isAdmin($userId)) {
			redirect('/dashboard');
		}
	}

	public function dashboard()
	{
		no_cache();
		$this->requireAdmin();

		$user = $_SESSION['user'];
		
		$userStats = User::getStatistics();
		$storyStats = Story::getStatisticsAdmin();

		require_once __DIR__ . '/../Views/admin/dashboard.php';
	}

	public function users()
	{
		no_cache();
		$this->requireAdmin();

		$user = $_SESSION['user'];
		$users = User::getAllWithRoles();
		$roles = User::getRoles();

		require_once __DIR__ . '/../Views/admin/users.php';
	}

	public function createUser()
	{
		$this->requireAdmin();

		$name = trim($_POST['name'] ?? '');
		$email = trim($_POST['email'] ?? '');
		$password = $_POST['password'] ?? '';
		$roleId = isset($_POST['role_id']) ? (int)$_POST['role_id'] : 0;

		if (empty($name) || empty($email) || empty($password) || $roleId <= 0) {
			json_response(false, 'Todos los campos son obligatorios', [], 400);
		}

		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			json_response(false, 'Email inválido', [], 400);
		}

		if (strlen($password) < 6) {
			json_response(false, 'La contraseña debe tener al menos 6 caracteres', [], 400);
		}

		$userId = User::createUserWithRole($name, $email, $password, $roleId);

		if (!$userId) {
			json_response(false, 'No se pudo crear el usuario. El email puede estar en uso.', [], 500);
		}

		json_response(true, 'Usuario creado exitosamente', ['id' => $userId], 201);
	}

	public function updateUser()
	{
		$this->requireAdmin();

		$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
		$name = trim($_POST['name'] ?? '');
		$email = trim($_POST['email'] ?? '');
		$roleId = isset($_POST['role_id']) ? (int)$_POST['role_id'] : 0;

		if ($id <= 0) {
			json_response(false, 'ID de usuario inválido', [], 400);
		}

		if (empty($name) || empty($email) || $roleId <= 0) {
			json_response(false, 'Todos los campos son obligatorios', [], 400);
		}

		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			json_response(false, 'Email inválido', [], 400);
		}

		$ok = User::updateUserAdmin($id, [
			'name' => $name,
			'email' => $email,
			'role_id' => $roleId
		]);

		if (!$ok) {
			json_response(false, 'No se pudo actualizar el usuario', [], 500);
		}

		json_response(true, 'Usuario actualizado exitosamente');
	}

	public function deleteUser()
	{
		$this->requireAdmin();

		$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

		if ($id <= 0) {
			json_response(false, 'ID de usuario inválido', [], 400);
		}

			// No permitir eliminar al propio usuario
		if ($id === (int)$_SESSION['user']['id']) {
			json_response(false, 'No puedes eliminarte a ti mismo', [], 403);
		}

		$ok = User::softDelete($id);

		if (!$ok) {
			json_response(false, 'No se pudo eliminar el usuario', [], 500);
		}

		json_response(true, 'Usuario eliminado exitosamente');
	}

	public function restoreUser()
	{
		$this->requireAdmin();

		$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

		if ($id <= 0) {
			json_response(false, 'ID de usuario inválido', [], 400);
		}

		$ok = User::restore($id);

		if (!$ok) {
			json_response(false, 'No se pudo restaurar el usuario', [], 500);
		}

		json_response(true, 'Usuario restaurado exitosamente');
	}

	public function stories()
	{
		no_cache();
		$this->requireAdmin();

		$user = $_SESSION['user'];
		$stories = Story::getAllWithAuthors();

		require_once __DIR__ . '/../Views/admin/stories.php';
	}

	public function deleteStory()
	{
		$this->requireAdmin();

		$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

		if ($id <= 0) {
			json_response(false, 'ID de artículo inválido', [], 400);
		}

		$db = Database::getInstance();
		$stmt = $db->prepare("UPDATE stories SET deleted_at = NOW() WHERE id = ? LIMIT 1");
		$ok = $stmt->execute([$id]);

		if (!$ok) {
			json_response(false, 'No se pudo eliminar el artículo', [], 500);
		}

		json_response(true, 'Artículo eliminado exitosamente');
	}

	public function restoreStory()
	{
		$this->requireAdmin();

		$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

		if ($id <= 0) {
			json_response(false, 'ID de artículo inválido', [], 400);
		}

		$ok = Story::restore($id);

		if (!$ok) {
			json_response(false, 'No se pudo restaurar el artículo', [], 500);
		}

		json_response(true, 'Artículo restaurado exitosamente');
	}

	public function changeStoryStatus()
	{
		$this->requireAdmin();

		$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
		$status = $_POST['status'] ?? '';

		if ($id <= 0) {
			json_response(false, 'ID de artículo inválido', [], 400);
		}

		$allowedStatus = ['draft', 'published', 'archived'];
		if (!in_array($status, $allowedStatus)) {
			json_response(false, 'Estado inválido', [], 400);
		}

		$story = Story::findByIdForAuthor($id, 0);
		if (!$story) {
			$db = Database::getInstance();
			$stmt = $db->prepare("SELECT author_id FROM stories WHERE id = ? LIMIT 1");
			$stmt->execute([$id]);
			$authorId = $stmt->fetchColumn();
			if (!$authorId) {
				json_response(false, 'Artículo no encontrado', [], 404);
			}
		} else {
			$authorId = $story['author_id'];
		}

		$ok = Story::updateStory($id, $authorId, [
			'title' => $story['title'] ?? 'Sin título',
			'status' => $status,
			'summary' => $story['summary'] ?? null,
			'content' => $story['content'] ?? null,
			'cover_url' => $story['cover_url'] ?? null,
			'visibility' => $story['visibility'] ?? 'public'
		]);

		if (!$ok) {
			json_response(false, 'No se pudo cambiar el estado del artículo', [], 500);
		}

		json_response(true, 'Estado actualizado exitosamente');
	}
}


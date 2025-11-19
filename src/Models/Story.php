<?php

namespace App\Models;

use App\Core\Database;
use PDO;
use App\Models\Follow;

// modelo para interactuar con la tabla stories
class Story
{
	// obtiene una historia por id verificando que el autor es el mismo
	public static function findByIdForAuthor(int $id, int $authorId): ?array
	{
		$db = Database::getInstance();
		$stmt = $db->prepare("
			SELECT id, author_id, title, slug, summary, content, cover_url, status, visibility, published_at, created_at, updated_at
			FROM stories
			WHERE id = ? AND author_id = ? AND deleted_at IS NULL
			LIMIT 1
		");
		$stmt->execute([$id, $authorId]);
		$row = $stmt->fetch(PDO::FETCH_ASSOC);
		return $row ?: null;
	}

	// busca por slug permitiendo ver si es publico publicado o si es el autor
	public static function findBySlugForViewer(string $slug, ?int $viewerUserId = null): ?array
	{
		$db = Database::getInstance();
		$stmt = $db->prepare("
			SELECT s.id, s.author_id, s.title, s.slug, s.summary, s.content, s.cover_url, s.status, s.visibility, s.published_at, s.created_at, s.updated_at,
			       u.name AS author_name, u.avatar_url AS author_avatar
			FROM stories s
			LEFT JOIN users u ON u.id = s.author_id
			WHERE s.slug = ? AND s.deleted_at IS NULL
			LIMIT 1
		");
		$stmt->execute([$slug]);
		$story = $stmt->fetch(PDO::FETCH_ASSOC);
		if (!$story) {
			return null;
		}

		// reglas de acceso:
		// - si es publicado y publico: visible para todos
		// - si el viewer es el autor: puede ver en cualquier estado
		$isAuthor = $viewerUserId && (int)$story['author_id'] === (int)$viewerUserId;
		$isPublicPublished = $story['status'] === 'published' && $story['visibility'] === 'public';
		$isFollowersPublished = $story['status'] === 'published' && $story['visibility'] === 'followers';

		if ($isPublicPublished || $isAuthor) {
			return $story;
		}

		// permitir a seguidores cuando visibility = followers
		if ($isFollowersPublished && $viewerUserId) {
			if (Follow::isFollowing((int)$viewerUserId, (int)$story['author_id'])) {
				return $story;
			}
		}

		return null;
	}

	// actualiza una historia no cambia el slug para mantener la url estable
	public static function updateStory(int $id, int $authorId, array $data): bool
	{
		$db = Database::getInstance();
		$title = trim($data['title'] ?? '');
		$summary = $data['summary'] ?? null;
		$content = $data['content'] ?? null;
		$coverUrl = $data['cover_url'] ?? null;
		$status = $data['status'] ?? 'draft';
		$visibility = $data['visibility'] ?? 'public';

		if ($title === '') {
			return false;
		}

		$allowedStatus = ['draft', 'published', 'archived'];
		if (!in_array($status, $allowedStatus, true)) {
			$status = 'draft';
		}
		$allowedVisibility = ['public', 'followers', 'private'];
		if (!in_array($visibility, $allowedVisibility, true)) {
			$visibility = 'public';
		}

		$publishedAt = null;
		if ($status === 'published') {
			$publishedAt = date('Y-m-d H:i:s');
		}

		$stmt = $db->prepare("
			UPDATE stories
			SET title = ?, summary = ?, content = ?, cover_url = ?, status = ?, visibility = ?, published_at = ?
			WHERE id = ? AND author_id = ?
			LIMIT 1
		");
		return $stmt->execute([
			$title,
			$summary,
			$content,
			$coverUrl,
			$status,
			$visibility,
			$publishedAt,
			$id,
			$authorId
		]);
	}
	// obtiene historias por autor filtradas por estado
	public static function findByAuthor(int $authorId, ?string $status = null): array
	{
		$db = Database::getInstance();
		$allowed = ['draft', 'published', 'archived'];
		if ($status !== null && !in_array($status, $allowed, true)) {
			$status = null;
		}

		if ($status) {
			$stmt = $db->prepare("
				SELECT id, title, summary, status, visibility, slug, cover_url, published_at, created_at, updated_at
				FROM stories
				WHERE author_id = ? AND status = ? AND deleted_at IS NULL
				ORDER BY updated_at DESC
			");
			$stmt->execute([$authorId, $status]);
		} else {
			$stmt = $db->prepare("
				SELECT id, title, summary, status, visibility, slug, cover_url, published_at, created_at, updated_at
				FROM stories
				WHERE author_id = ? AND deleted_at IS NULL
				ORDER BY updated_at DESC
			");
			$stmt->execute([$authorId]);
		}

		return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
	}

	// retorna conteos por estado y total
	public static function countsByStatus(int $authorId): array
	{
		$db = Database::getInstance();
		$stmt = $db->prepare("
			SELECT status, COUNT(*) as cnt
			FROM stories
			WHERE author_id = ? AND deleted_at IS NULL
			GROUP BY status
		");
		$stmt->execute([$authorId]);
		$rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

		$counts = [
			'total' => 0,
			'published' => 0,
			'draft' => 0,
			'archived' => 0,
		];
		foreach ($rows as $row) {
			$status = $row['status'];
			$cnt = (int)$row['cnt'];
			$counts['total'] += $cnt;
			if (isset($counts[$status])) {
				$counts[$status] = $cnt;
			}
		}
		return $counts;
	}
	// genera un slug basico a partir del titulo
	public static function slugify(string $text): string
	{
		$text = trim($text);
		// convertir a ascii basico
		$converted = @iconv('UTF-8', 'ASCII//TRANSLIT', $text);
		if ($converted !== false) {
			$text = $converted;
		}
		// minusculas y reemplazos
		$text = strtolower($text);
		$text = preg_replace('/[^a-z0-9]+/i', '-', $text);
		$text = trim($text, '-');
		return $text !== '' ? $text : 'story';
	}

	// asegura que el slug sea unico anexando sufijos numericos si es necesario
	public static function generateUniqueSlug(string $baseSlug): string
	{
		$db = Database::getInstance();
		$slug = $baseSlug;
		$index = 1;
		$stmt = $db->prepare("SELECT COUNT(1) FROM stories WHERE slug = ?");
		while (true) {
			$stmt->execute([$slug]);
			$exists = (int)$stmt->fetchColumn() > 0;
			if (!$exists) {
				return $slug;
			}
			$index++;
			$slug = $baseSlug . '-' . $index;
		}
	}

	// crea una nueva historia y retorna su id o null si hay error
	public static function create(array $data): ?int
	{
		$db = Database::getInstance();

		$authorId = (int)($data['author_id'] ?? 0);
		$title = trim($data['title'] ?? '');
		$summary = $data['summary'] ?? null;
		$content = $data['content'] ?? null;
		$coverUrl = $data['cover_url'] ?? null;
		$status = $data['status'] ?? 'draft';
		$visibility = $data['visibility'] ?? 'public';

		if ($authorId <= 0 || $title === '') {
			return null;
		}

		$allowedStatus = ['draft', 'published', 'archived'];
		if (!in_array($status, $allowedStatus, true)) {
			$status = 'draft';
		}
		$allowedVisibility = ['public', 'followers', 'private'];
		if (!in_array($visibility, $allowedVisibility, true)) {
			$visibility = 'public';
		}

		$baseSlug = self::slugify($title);
		$slug = self::generateUniqueSlug($baseSlug);

		$publishedAt = null;
		if ($status === 'published') {
			$publishedAt = date('Y-m-d H:i:s');
		}

		$stmt = $db->prepare("
			INSERT INTO stories (author_id, title, slug, summary, content, cover_url, status, visibility, published_at)
			VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
		");
		$ok = $stmt->execute([
			$authorId,
			$title,
			$slug,
			$summary,
			$content,
			$coverUrl,
			$status,
			$visibility,
			$publishedAt
		]);

		if (!$ok) {
			return null;
		}

		return (int)$db->lastInsertId();
	}

	public static function softDelete(int $id, int $authorId): bool
	{
		$db = Database::getInstance();
		$stmt = $db->prepare("
			UPDATE stories
			SET deleted_at = NOW()
			WHERE id = ? AND author_id = ? AND deleted_at IS NULL
			LIMIT 1
		");
		return $stmt->execute([$id, $authorId]);
	}

	 // obtiene artículos publicos publicados de un autor
	 // @param int $authorId id del autor
	 // @param int $limit limite de resultados
	 // @return array Lista de artículos publicos
	public static function getPublicStoriesByAuthor(int $authorId, int $limit = 20): array
	{
		$db = Database::getInstance();
		$limit = (int)$limit;
		
		$stmt = $db->prepare("
			SELECT id, title, slug, summary, cover_url, published_at, created_at, updated_at
			FROM stories
			WHERE author_id = ? 
			AND status = 'published' 
			AND visibility = 'public'
			AND deleted_at IS NULL
			ORDER BY published_at DESC, created_at DESC
			LIMIT " . $limit . "
		");
		$stmt->execute([$authorId]);
		return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
	}

	public static function countPublicStoriesByAuthor(int $authorId): int
	{
		$db = Database::getInstance();
		$stmt = $db->prepare("
			SELECT COUNT(*) 
			FROM stories
			WHERE author_id = ? 
			AND status = 'published' 
			AND visibility = 'public'
			AND deleted_at IS NULL
		");
		$stmt->execute([$authorId]);
		return (int)$stmt->fetchColumn();
	}

	// guarda una historia en la biblioteca del usuario
	// @param int $userId id del usuario
	// @param int $storyId id de la historia
	// @return bool true si se guardo correctamente
	public static function saveToLibrary(int $userId, int $storyId): bool
	{
		$db = Database::getInstance();
		try {
			$stmt = $db->prepare("
				INSERT IGNORE INTO library_items (user_id, story_id, created_at)
				VALUES (?, ?, NOW())
			");
			return $stmt->execute([$userId, $storyId]);
		} catch (\PDOException $e) {
			return false;
		}
	}


	public static function removeFromLibrary(int $userId, int $storyId): bool
	{
		$db = Database::getInstance();
		$stmt = $db->prepare("
			DELETE FROM library_items
			WHERE user_id = ? AND story_id = ?
		");
		return $stmt->execute([$userId, $storyId]);
	}

	public static function isInLibrary(int $userId, int $storyId): bool
	{
		$db = Database::getInstance();
		$stmt = $db->prepare("
			SELECT COUNT(*) 
			FROM library_items
			WHERE user_id = ? AND story_id = ?
		");
		$stmt->execute([$userId, $storyId]);
		return (int)$stmt->fetchColumn() > 0;
	}

	public static function getLibraryStories(int $userId, ?string $orderBy = 'date'): array
	{
		$db = Database::getInstance();
			
		// determinar el orden
		$orderClause = 'li.created_at DESC';
		if ($orderBy === 'title') {
			$orderClause = 's.title ASC';
		} elseif ($orderBy === 'author') {
			$orderClause = 'u.name ASC';
		}
		
		$stmt = $db->prepare("
			SELECT 
				s.id, 
				s.title, 
				s.slug, 
				s.summary, 
				s.cover_url,
				s.published_at,
				s.created_at,
				s.author_id,
				u.name AS author_name,
				u.avatar_url AS author_avatar,
				li.created_at AS saved_at
			FROM library_items li
			INNER JOIN stories s ON s.id = li.story_id
			INNER JOIN users u ON u.id = s.author_id
			WHERE li.user_id = ? 
			AND s.deleted_at IS NULL
			AND s.status = 'published'
			ORDER BY {$orderClause}
		");
		$stmt->execute([$userId]);
		return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
	}

	public static function countLibraryStories(int $userId): int
	{
		$db = Database::getInstance();
		$stmt = $db->prepare("
			SELECT COUNT(*) 
			FROM library_items li
			INNER JOIN stories s ON s.id = li.story_id
			WHERE li.user_id = ? 
			AND s.deleted_at IS NULL
		");
		$stmt->execute([$userId]);
		return (int)$stmt->fetchColumn();
	}

	 // busca articulos publicos con filtros
	 // @param string $searchText texto a buscar en titulo o resumen
	 // @param string|null $visibility filtro de visibilidad (public, followers, private)
	 // @param int|null $authorId filtrar por autor especifico
	 // @param int $limit limite de resultados
	 // @return array lista de articulos encontrados
	public static function searchPublicStories(
		string $searchText = '',
		?string $visibility = null,
		?int $authorId = null,
		int $limit = 50
	): array {
		$db = Database::getInstance();
		$params = [];
		
		$limit = (int)$limit;
		if ($limit <= 0 || $limit > 100) {
			$limit = 50;
		}
		
		$sql = "
			SELECT 
				s.id, 
				s.title, 
				s.slug, 
				s.summary, 
				s.cover_url,
				s.visibility,
				s.published_at,
				s.created_at,
				s.author_id,
				u.name AS author_name,
				u.avatar_url AS author_avatar
			FROM stories s
			INNER JOIN users u ON u.id = s.author_id
			WHERE s.status = 'published'
			AND s.deleted_at IS NULL
			AND u.deleted_at IS NULL
		";
		
		// filtro de busqueda por texto
		if (!empty($searchText)) {
			$sql .= " AND (s.title LIKE ? OR s.summary LIKE ?)";
			$searchParam = '%' . $searchText . '%';
			$params[] = $searchParam;
			$params[] = $searchParam;
		}
		
		// filtro de visibilidad
		if ($visibility && in_array($visibility, ['public', 'followers', 'private'])) {
			$sql .= " AND s.visibility = ?";
			$params[] = $visibility;
		} else {
			$sql .= " AND s.visibility = 'public'";
		}
		
		if ($authorId) {
			$sql .= " AND s.author_id = ?";
			$params[] = $authorId;
		}
		
		$sql .= " ORDER BY s.published_at DESC, s.created_at DESC LIMIT " . $limit;
		
		$stmt = $db->prepare($sql);
		$stmt->execute($params);
		return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
	}

	 // cuenta articulos publicos que coinciden con los filtros
	 // @param string $searchText texto a buscar
	 // @param string|null $visibility filtro de visibilidad
	 // @param int|null $authorId filtrar por autor
	 // @return int cantidad de articulos encontrados
	public static function countSearchResults(
		string $searchText = '',
		?string $visibility = null,
		?int $authorId = null
	): int {
		$db = Database::getInstance();
		$params = [];
		
		$sql = "
			SELECT COUNT(*) 
			FROM stories s
			INNER JOIN users u ON u.id = s.author_id
			WHERE s.status = 'published'
			AND s.deleted_at IS NULL
			AND u.deleted_at IS NULL
		";
		
		if (!empty($searchText)) {
			$sql .= " AND (s.title LIKE ? OR s.summary LIKE ?)";
			$searchParam = '%' . $searchText . '%';
			$params[] = $searchParam;
			$params[] = $searchParam;
		}
		
		if ($visibility && in_array($visibility, ['public', 'followers', 'private'])) {
			$sql .= " AND s.visibility = ?";
			$params[] = $visibility;
		} else {
			$sql .= " AND s.visibility = 'public'";
		}
		
		if ($authorId) {
			$sql .= " AND s.author_id = ?";
			$params[] = $authorId;
		}
		
		$stmt = $db->prepare($sql);
		$stmt->execute($params);
		return (int)$stmt->fetchColumn();
	}

	// metodos administrativos
	public static function getAllWithAuthors(): array
	{
		$db = Database::getInstance();
		$stmt = $db->prepare("
			SELECT s.id, s.title, s.slug, s.summary, s.cover_url, s.status, s.visibility, 
			       s.published_at, s.created_at, s.updated_at, s.deleted_at,
			       u.name as author_name, u.email as author_email, s.author_id
			FROM stories s
			INNER JOIN users u ON s.author_id = u.id
			ORDER BY s.created_at DESC
		");
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
	}

	public static function getStatisticsAdmin(): array
	{
		$db = Database::getInstance();
		
		$stmt = $db->query("SELECT COUNT(*) FROM stories WHERE deleted_at IS NULL");
		$total = $stmt->fetchColumn();
		
		$stmt = $db->query("SELECT COUNT(*) FROM stories WHERE deleted_at IS NOT NULL");
		$deleted = $stmt->fetchColumn();
		
		$stmt = $db->query("
			SELECT status, COUNT(*) as count
			FROM stories
			WHERE deleted_at IS NULL
			GROUP BY status
		");
		$byStatus = $stmt->fetchAll(PDO::FETCH_ASSOC);
		
		$stmt = $db->query("
			SELECT visibility, COUNT(*) as count
			FROM stories
			WHERE deleted_at IS NULL AND status = 'published'
			GROUP BY visibility
		");
		$byVisibility = $stmt->fetchAll(PDO::FETCH_ASSOC);
		
		$stmt = $db->query("
			SELECT COUNT(*) FROM stories 
			WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
			AND deleted_at IS NULL
		");
		$newStories = $stmt->fetchColumn();
		
		return [
			'total' => (int)$total,
			'deleted' => (int)$deleted,
			'by_status' => $byStatus,
			'by_visibility' => $byVisibility,
			'new_last_30_days' => (int)$newStories
		];
	}


	 // restaura una historia eliminada
	public static function restore(int $storyId): bool
	{
		$db = Database::getInstance();
		$stmt = $db->prepare("UPDATE stories SET deleted_at = NULL WHERE id = ?");
		return $stmt->execute([$storyId]);
	}

	public static function hardDelete(int $storyId): bool
	{
		$db = Database::getInstance();
		$stmt = $db->prepare("DELETE FROM stories WHERE id = ?");
		return $stmt->execute([$storyId]);
	}
}



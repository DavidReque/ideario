<?php

namespace App\Models;

use App\Core\Database;
use PDO;

//maneja relaciones de seguimiento entre usuarios
class Follow
{
	// verifica si un usuario sigue a otro
	public static function isFollowing(int $followerId, int $followedId): bool
	{

		if ($followerId <= 0 || $followedId <= 0) {
			return false;
		}
		$db = Database::getInstance();
		// consulta para verificar si el usuario sigue al otro
		$stmt = $db->prepare("SELECT 1 FROM user_follows WHERE follower_id = ? AND followed_id = ? LIMIT 1");
		$stmt->execute([$followerId, $followedId]);
		return (bool)$stmt->fetch(PDO::FETCH_COLUMN); // devuelve true si el usuario sigue al otro, false en caso contrario
	}

	public static function follow(int $followerId, int $followedId): bool
	{
		// si el usuario no existe o el usuario que sigue no existe, o el usuario que sigue es el mismo que el usuario que sigue, devuelve false
		if ($followerId <= 0 || $followedId <= 0 || $followerId === $followedId) {
			return false;
		}
		$db = Database::getInstance();
		// evitar duplicados; PRIMARY KEY (follower_id, followed_id) asegura unicidad
		// inserta el usuario que sigue al otro usuario
		$stmt = $db->prepare("INSERT IGNORE INTO user_follows (follower_id, followed_id) VALUES (?, ?)");
		return $stmt->execute([$followerId, $followedId]);
	}

	// $followerId es el usuario que deja de seguir al usuario $followedId
	public static function unfollow(int $followerId, int $followedId): bool
	{
		if ($followerId <= 0 || $followedId <= 0) {
			return false;
		}
		$db = Database::getInstance();
		$stmt = $db->prepare("DELETE FROM user_follows WHERE follower_id = ? AND followed_id = ?");
		return $stmt->execute([$followerId, $followedId]);
	}

	public static function countFollowers(int $userId): int
	{
		if ($userId <= 0) {
			return 0;
		}
		$db = Database::getInstance();
		$stmt = $db->prepare("SELECT COUNT(*) FROM user_follows WHERE followed_id = ?");
		$stmt->execute([$userId]);
		return (int)$stmt->fetch(PDO::FETCH_COLUMN);
	}

	// cuenta los usuarios que sigue un usuario
	public static function countFollowing(int $userId): int
	{
		if ($userId <= 0) {
			return 0;
		}
		$db = Database::getInstance();
		$stmt = $db->prepare("SELECT COUNT(*) FROM user_follows WHERE follower_id = ?");
		$stmt->execute([$userId]);
		return (int)$stmt->fetch(PDO::FETCH_COLUMN);
	}
}

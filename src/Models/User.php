<?php

namespace App\Models;

use App\Core\Database;
use PDO;

// se encarga de interactuar con la tabla de usuarios
class User
{
    public static function encontrarPorEmail($email)
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND deleted_at IS NULL");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function encontrarPorId(int $id)
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ? AND deleted_at IS NULL LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function crearUsuario($name, $email, $password)
    {
        try {
            $db = Database::getInstance();
            
            // verificar si el email ya existe
            $existingUser = self::encontrarPorEmail($email);
            if ($existingUser) {
                return false; // email ya existe
            }
            
            // hashear la contraseña
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            
            // obtener el role_id del rol 'author' por defecto
            $roleStmt = $db->prepare("SELECT id FROM roles WHERE slug = 'author' LIMIT 1");
            $roleStmt->execute();
            $roleId = $roleStmt->fetchColumn();
            
            // si no existe el rol 'author', usar el primer rol disponible
            if (!$roleId) {
                $roleStmt = $db->prepare("SELECT id FROM roles ORDER BY id LIMIT 1");
                $roleStmt->execute();
                $roleId = $roleStmt->fetchColumn();
            }
            
            // si no hay roles en la base de datos, lanzar error
            if (!$roleId) {
                throw new \Exception('No hay roles disponibles en la base de datos');
            }
            
            // insertar el nuevo usuario
            $stmt = $db->prepare("INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hashedPassword, $roleId]);
            
            // retornar el ID del usuario creado
            return $db->lastInsertId();
        } catch (\Exception $e) {
            error_log('Error al crear cuenta: ' . $e->getMessage());
            return false;
        }
    }

    public static function emailInUseByOther(string $email, int $excludeUserId): bool
    {
        $db = Database::getInstance();
        // seleccionar el numero de usuarios con el mismo email excepto el usuario excluido
        $stmt = $db->prepare("SELECT COUNT(1) FROM users WHERE email = ? AND id <> ?");
        $stmt->execute([$email, $excludeUserId]);
        return (bool)$stmt->fetchColumn();
    }

    public static function actualizarPerfil(int $userId, string $name, string $email): bool
    {
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            return $stmt->execute([$name, $email, $userId]);
        } catch (\Exception $e) {
            error_log('Error al actualizar perfil: ' . $e->getMessage());
            return false;
        }
    }

    public static function actualizarPassword(int $userId, string $hashedPassword): bool
    {
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
            return $stmt->execute([$hashedPassword, $userId]);
        } catch (\Exception $e) {
            error_log('Error al actualizar contraseña: ' . $e->getMessage());
            return false;
        }
    }

    public static function softDelete(int $userId): bool
    {
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare("UPDATE users SET deleted_at = NOW() WHERE id = ?");
            return $stmt->execute([$userId]);
        } catch (\Exception $e) {
            error_log('Error al eliminar (soft delete): ' . $e->getMessage());
            return false;
        }
    }

    // busca usuarios por nombre o email 
    // @param string $query termino de busqueda
    // @param int $limit limite de resultados
    // @return array lista de usuarios encontrados
    public static function search(string $query, int $limit = 20): array
    {
        $db = Database::getInstance();
        $searchTerm = '%' . $query . '%';
        $limit = (int)$limit; // asegurar que sea entero
        
        // LIMIT debe ser concatenado directamente, no como parametro preparado
        $stmt = $db->prepare("
            SELECT id, name, email, avatar_url, bio, created_at
            FROM users
            WHERE (name LIKE ? OR email LIKE ?)
            AND deleted_at IS NULL
            ORDER BY name ASC
            LIMIT " . $limit . "
        ");
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    // obtiene información publica de un usuario por ID
    // @param int $id ID del usuario
    // @return array|null Datos del usuario o null si no existe
    public static function getPublicProfile(int $id): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT id, name, email, avatar_url, bio, created_at
            FROM users
            WHERE id = ? AND deleted_at IS NULL
            LIMIT 1
        ");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }

    // metodos administrativos

    // obtiene todos los usuarios con informacion de rol
    // @return array lista de usuarios con roles
    public static function getAllWithRoles(): array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT u.id, u.name, u.email, u.avatar_url, u.bio, u.created_at, u.last_login_at, u.deleted_at,
                   r.name as role_name, r.slug as role_slug
            FROM users u
            INNER JOIN roles r ON u.role_id = r.id
            ORDER BY u.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    // crea un usuario con rol especifico (para admin)
    // @param string $name nombre
    // @param string $email email
    // @param string $password contraseña
    // @param int $roleId ID del rol
    // @return int|false ID del usuario creado o false
    public static function createUserWithRole(string $name, string $email, string $password, int $roleId)
    {
        try {
            $db = Database::getInstance();
            
            // Verificar si el email ya existe
            $existingUser = self::encontrarPorEmail($email);
            if ($existingUser) {
                return false;
            }
            
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            
            $stmt = $db->prepare("INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hashedPassword, $roleId]);
            
            return $db->lastInsertId();
        } catch (\Exception $e) {
            error_log('Error al crear usuario: ' . $e->getMessage());
            return false;
        }
    }

    // actualiza un usuario completo (para admin)
    // @param int $userId ID del usuario
    // @param array $data Datos a actualizar
    // @return bool
    public static function updateUserAdmin(int $userId, array $data): bool
    {
        try {
            $db = Database::getInstance();
            
            $name = $data['name'] ?? '';
            $email = $data['email'] ?? '';
            $roleId = isset($data['role_id']) ? (int)$data['role_id'] : null;
            
            if (empty($name) || empty($email) || !$roleId) {
                return false;
            }
            
            // Verificar si el email está en uso por otro usuario
            $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $userId]);
            if ($stmt->fetchColumn() > 0) {
                return false;
            }
            
            $stmt = $db->prepare("UPDATE users SET name = ?, email = ?, role_id = ? WHERE id = ?");
            return $stmt->execute([$name, $email, $roleId, $userId]);
        } catch (\Exception $e) {
            error_log('Error al actualizar usuario: ' . $e->getMessage());
            return false;
        }
    }

    // restaura un usuario eliminado (para admin)
    // @param int $userId ID del usuario
    // @return bool
    public static function restore(int $userId): bool
    {
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare("UPDATE users SET deleted_at = NULL WHERE id = ?");
            return $stmt->execute([$userId]);
        } catch (\Exception $e) {
            error_log('Error al restaurar usuario: ' . $e->getMessage());
            return false;
        }
    }

    // elimina permanentemente un usuario (para admin)
    // @param int $userId ID del usuario
    // @return bool
    public static function hardDelete(int $userId): bool
    {
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
            return $stmt->execute([$userId]);
        } catch (\Exception $e) {
            error_log('Error al eliminar usuario permanentemente: ' . $e->getMessage());
            return false;
        }
    }

    // obtiene todos los roles disponibles
    public static function getRoles(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT id, name, slug, description FROM roles ORDER BY id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    // verifica si un usuario es administrador
    public static function isAdmin(int $userId): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT r.slug
            FROM users u
            INNER JOIN roles r ON u.role_id = r.id
            WHERE u.id = ? AND u.deleted_at IS NULL
            LIMIT 1
        ");
        $stmt->execute([$userId]);
        $role = $stmt->fetchColumn();
        return $role === 'admin';
    }

    // obtiene estadisticas generales de usuarios
    public static function getStatistics(): array
    {
        $db = Database::getInstance();
        
        // total de usuarios activos
        $stmt = $db->query("SELECT COUNT(*) FROM users WHERE deleted_at IS NULL");
        $total = $stmt->fetchColumn();
        
        // usuarios eliminados
        $stmt = $db->query("SELECT COUNT(*) FROM users WHERE deleted_at IS NOT NULL");
        $deleted = $stmt->fetchColumn();
        
        // usuarios por rol
        $stmt = $db->query("
            SELECT r.name, COUNT(u.id) as count
            FROM roles r
            LEFT JOIN users u ON r.id = u.role_id AND u.deleted_at IS NULL
            GROUP BY r.id, r.name
        ");
        $byRole = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // nuevos usuarios (ultimos 30 dias)
        $stmt = $db->query("
            SELECT COUNT(*) FROM users 
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            AND deleted_at IS NULL
        ");
        $newUsers = $stmt->fetchColumn();
        
        return [
            'total' => (int)$total,
            'deleted' => (int)$deleted,
            'by_role' => $byRole,
            'new_last_30_days' => (int)$newUsers
        ];
    }
}

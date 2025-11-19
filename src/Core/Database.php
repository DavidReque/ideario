<?php

namespace App\Core;

use PDO;
use PDOException;

// centraliza la conexion a la base de datos
class Database
{
    private static $instance = null;

    public static function getInstance()
    {
        if (!self::$instance) {
            $config = include __DIR__ . '/../../config/database.php';
            try {
                /*self::$instance = new PDO(
                    "mysql:host={$config['host']};dbname={$config
                    ['dbname']};charset=utf8mb4",
                    $config['user'],
                    $config['pass']
                );*/
                $portPart = isset($config['port']) ? ";port={$config['port']}" : '';
                $charset = isset($config['charset']) ? $config['charset'] : 'utf8mb4';
                $dsn = "mysql:host={$config['host']}{$portPart};dbname={$config['dbname']};charset={$charset}";

                self::$instance = new PDO($dsn, $config['user'], $config['pass']);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Error de conexión: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}

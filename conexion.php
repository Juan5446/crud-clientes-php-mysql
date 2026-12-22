<?php
/**
 * Conexión a MySQL con PDO - EstudioTes
 * Ajusta usuario y contraseña según tu servidor local (XAMPP: root sin clave).
 */
$host    = 'localhost';
$base    = 'estudiotes_crud';
$usuario = 'root';
$clave   = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$base;charset=utf8mb4",
        $usuario,
        $clave,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION] // errores como excepciones
    );
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

<?php
require_once '/var/www/html/conexion.php';
if (PHP_SAPI !== 'cli') exit;
$con = conectar();
foreach (explode(';', file_get_contents(__DIR__ . '/schema.sql')) as $sql) {
    if (trim($sql) !== '') $con->query($sql);
}
$usuario = getenv('APP_ADMIN_USER') ?: 'admin';
$password = getenv('APP_ADMIN_PASSWORD');
if ($password !== false && $password !== '') {
    if (strlen($password) < 12) {
        throw new RuntimeException('APP_ADMIN_PASSWORD debe tener al menos 12 caracteres.');
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $con->prepare('INSERT INTO academia (usuario, password) VALUES (?, ?) ON DUPLICATE KEY UPDATE password = ?');
    $stmt->bind_param('sss', $usuario, $hash, $hash);
    $stmt->execute();
}
echo "Base de datos lista.\n";

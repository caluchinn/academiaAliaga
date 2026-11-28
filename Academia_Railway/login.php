<?php
require_once __DIR__ . '/conexion.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}
$usuario = $_POST['usuario'] ?? '';
$password = $_POST['password'] ?? '';
try {
    $con = conectar();
    $sql = $con->prepare('SELECT password FROM academia WHERE usuario = ?');
    $sql->bind_param('s', $usuario);
    $sql->execute();
    $sql->bind_result($hash);
    if ($sql->fetch() && password_verify($password, $hash)) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario;
        header('Location: pagina.php');
        exit;
    }
    echo "<script>alert('Usuario Incorrecto');window.location.href='login.html';</script>";
} catch (Throwable $e) {
    error_log('Error de login: ' . $e->getMessage());
    http_response_code(500);
    echo 'No se pudo conectar con la base de datos.';
}

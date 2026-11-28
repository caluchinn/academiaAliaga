<?php
require_once __DIR__ . '/conexion.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contactos.html');
    exit;
}
$nombres = trim($_POST['nombres'] ?? '');
$direction = trim($_POST['direction'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$comentarios = trim($_POST['comentarios'] ?? '');
if ($nombres === '' || $direction === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL) || $comentarios === '') {
    echo "<script>alert('Completa correctamente los campos');window.location.href='contactos.html';</script>";
    exit;
}
try {
    $con = conectar();
    $sql = $con->prepare('INSERT INTO datos (nombres, direction, correo, comentarios) VALUES (?, ?, ?, ?)');
    $sql->bind_param('ssss', $nombres, $direction, $correo, $comentarios);
    $sql->execute();
    echo "<script>alert('Datos enviados correctamente');window.location.href='index.html';</script>";
} catch (Throwable $e) {
    error_log('Error de contacto: ' . $e->getMessage());
    http_response_code(500);
    echo 'No se pudieron guardar los datos.';
}

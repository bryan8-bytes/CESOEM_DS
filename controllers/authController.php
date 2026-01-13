<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];

    $db = new DB();
    $conn = $db->connect();

    $query = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
    $query->execute([$correo]);
    $usuario = $query->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($contrasena, $usuario['contraseña'])) {
        $_SESSION['usuario'] = $usuario;
        header('Location: ../index.php');
    } else {
        header('Location: ../views/login.php?error=1');
    }
}
?>

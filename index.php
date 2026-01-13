<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: views/login.php');
    exit;
}
include('views/partials/header.php');
include('views/partials/sidebar.php');
?>

<main>
    <h1>Bienvenido, <?= $_SESSION['usuario']['nombre'] ?></h1>
    <!-- Aquí irán tus secciones dinámicas -->
</main>

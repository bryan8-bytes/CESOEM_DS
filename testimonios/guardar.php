<?php
require_once '../config/db.php';
$db = new DB();
$conn = $db->connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $comentario = $_POST['comentario'];
    $fecha = $_POST['fecha'];

    $stmt = $conn->prepare("INSERT INTO testimonios (nombre, comentario, fecha) VALUES (?, ?, ?)");
    $stmt->execute([$nombre, $comentario, $fecha]);

    header('Location: listar.php');
}

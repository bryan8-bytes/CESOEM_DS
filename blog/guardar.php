<?php
require_once '../config/db.php';
$db = new DB();
$conn = $db->connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $fecha = $_POST['fecha'];

    $stmt = $conn->prepare("INSERT INTO blog (titulo, contenido, fecha) VALUES (?, ?, ?)");
    $stmt->execute([$titulo, $contenido, $fecha]);

    header('Location: listar.php');
}

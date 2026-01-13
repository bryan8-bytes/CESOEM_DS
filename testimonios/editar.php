<?php
require_once '../config/db.php';
$db = new DB();
$conn = $db->connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $comentario = $_POST['comentario'];
    $fecha = $_POST['fecha'];

    $stmt = $conn->prepare("UPDATE testimonios SET nombre = ?, comentario = ?, fecha = ? WHERE id = ?");
    $stmt->execute([$nombre, $comentario, $fecha, $id]);

    header('Location: listar.php');
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM testimonios WHERE id = ?");
$stmt->execute([$id]);
$testimonio = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<form method="POST">
    <input type="hidden" name="id" value="<?= $testimonio['id'] ?>">
    <input name="nombre" value="<?= $testimonio['nombre'] ?>" required><br>
    <textarea name="comentario" required><?= $testimonio['comentario'] ?></textarea><br>
    <input type="date" name="fecha" value="<?= $testimonio['fecha'] ?>" required><br>
    <button type="submit">Actualizar</button>
</form>

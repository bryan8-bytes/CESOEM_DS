<?php
require_once '../config/db.php';
$db = new DB();
$conn = $db->connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $fecha = $_POST['fecha'];

    $stmt = $conn->prepare("UPDATE blog SET titulo = ?, contenido = ?, fecha = ? WHERE id = ?");
    $stmt->execute([$titulo, $contenido, $fecha, $id]);

    header('Location: listar.php');
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM blog WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<form method="POST">
    <input type="hidden" name="id" value="<?= $post['id'] ?>">
    <input name="titulo" value="<?= htmlspecialchars($post['titulo']) ?>" required><br>
    <textarea name="contenido" rows="6" required><?= htmlspecialchars($post['contenido']) ?></textarea><br>
    <input type="date" name="fecha" value="<?= $post['fecha'] ?>" required><br>
    <button type="submit">Actualizar</button>
</form>

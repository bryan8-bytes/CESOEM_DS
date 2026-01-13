<?php
require_once '../config/db.php';
$db = new DB();
$conn = $db->connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];

    $stmt = $conn->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ? WHERE id = ?");
    $stmt->execute([$nombre, $descripcion, $precio, $id]);
    header('Location: listar.php');
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<form method="POST">
    <input type="hidden" name="id" value="<?= $producto['id'] ?>">
    <input name="nombre" value="<?= $producto['nombre'] ?>" required><br>
    <textarea name="descripcion" required><?= $producto['descripcion'] ?></textarea><br>
    <input type="number" name="precio" step="0.01" value="<?= $producto['precio'] ?>" required><br>
    <button type="submit">Actualizar</button>
</form>

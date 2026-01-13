<?php
require_once '../config/db.php';
$db = new DB();
$conn = $db->connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];

    $stmt = $conn->prepare("UPDATE proyecto SET nombre=?, descripcion=?, fecha_inicio=?, fecha_fin=? WHERE id=?");
    $stmt->execute([$nombre, $descripcion, $fecha_inicio, $fecha_fin, $id]);

    header('Location: listar.php');
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM proyecto WHERE id=?");
$stmt->execute([$id]);
$proyecto = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<form method="POST">
    <input type="hidden" name="id" value="<?= $proyecto['id'] ?>">
    <input name="nombre" value="<?= htmlspecialchars($proyecto['nombre']) ?>" required><br>
    <textarea name="descripcion" rows="6" required><?= htmlspecialchars($proyecto['descripcion']) ?></textarea><br>
    <label>Fecha Inicio:</label>
    <input type="date" name="fecha_inicio" value="<?= $proyecto['fecha_inicio'] ?>" required><br>
    <label>Fecha Fin:</label>
    <input type="date" name="fecha_fin" value="<?= $proyecto['fecha_fin'] ?>"><br>
    <button type="submit">Actualizar</button>
</form>

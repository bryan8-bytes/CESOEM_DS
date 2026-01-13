require_once '../config/db.php';
$db = new DB();
$conn = $db->connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];

    $stmt = $conn->prepare("UPDATE servicios SET nombre = ?, descripcion = ? WHERE id = ?");
    $stmt->execute([$nombre, $descripcion, $id]);
    header('Location: listar.php');
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM servicios WHERE id = ?");
$stmt->execute([$id]);
$servicio = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<form method="POST">
    <input type="hidden" name="id" value="<?= $servicio['id'] ?>">
    <input name="nombre" value="<?= $servicio['nombre'] ?>" required><br>
    <textarea name="descripcion" required><?= $servicio['descripcion'] ?></textarea><br>
    <button type="submit">Actualizar</button>
</form>

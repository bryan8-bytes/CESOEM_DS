<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../views/login.php');
    exit;
}
require_once '../config/db.php';
$db = new DB();
$conn = $db->connect();

// Obtener servicios
$stmt = $conn->query("SELECT * FROM servicios");
$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../views/partials/header.php'; ?>
<?php include '../views/partials/sidebar.php'; ?>

<main>
    <h2>Servicios</h2>
    <button onclick="abrirModal()">+ Agregar Servicio</button>

    <table border="1" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($servicios as $servicio): ?>
                <tr>
                    <td><?= $servicio['id'] ?></td>
                    <td><?= $servicio['nombre'] ?></td>
                    <td><?= $servicio['descripcion'] ?></td>
                    <td>
                        <a href="editar.php?id=<?= $servicio['id'] ?>"><img src="../assets/images/edit.png" width="20"></a>
                        <a href="eliminar.php?id=<?= $servicio['id'] ?>" onclick="return confirm('¿Eliminar este servicio?')">
                            <img src="../assets/images/delete.png" width="20">
                        </a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</main>

<!-- Modal -->
<div id="modalServicio" style="display:none; position:fixed; background:#0008; top:0; left:0; width:100%; height:100%; justify-content:center; align-items:center;">
    <form method="POST" action="guardar.php" style="background:white; padding:2rem; border-radius:8px;">
        <h3>Nuevo Servicio</h3>
        <input name="nombre" placeholder="Nombre del servicio" required><br><br>
        <textarea name="descripcion" placeholder="Descripción" required></textarea><br><br>
        <button type="submit">Guardar</button>
        <button type="button" onclick="cerrarModal()">Cancelar</button>
    </form>
</div>

<script>
function abrirModal() {
    document.getElementById('modalServicio').style.display = 'flex';
}
function cerrarModal() {
    document.getElementById('modalServicio').style.display = 'none';
}
</script>

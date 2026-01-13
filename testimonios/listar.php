<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../views/login.php');
    exit;
}
require_once '../config/db.php';
$db = new DB();
$conn = $db->connect();

$stmt = $conn->query("SELECT * FROM testimonios");
$testimonios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../views/partials/header.php'; ?>
<?php include '../views/partials/sidebar.php'; ?>

<main>
    <h2>Testimonios</h2>
    <button onclick="abrirModal()">+ Agregar Testimonio</button>

    <table border="1" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Cliente</th>
                <th>Comentario</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($testimonios as $t): ?>
                <tr>
                    <td><?= $t['id'] ?></td>
                    <td><?= $t['nombre'] ?></td>
                    <td><?= $t['comentario'] ?></td>
                    <td><?= $t['fecha'] ?></td>
                    <td>
                        <a href="editar.php?id=<?= $t['id'] ?>"><img src="../assets/images/edit.png" width="20"></a>
                        <a href="eliminar.php?id=<?= $t['id'] ?>" onclick="return confirm('¿Eliminar este testimonio?')">
                            <img src="../assets/images/delete.png" width="20">
                        </a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</main>

<!-- Modal -->
<div id="modalTestimonio" style="display:none; position:fixed; background:#0008; top:0; left:0; width:100%; height:100%; justify-content:center; align-items:center;">
    <form method="POST" action="guardar.php" style="background:white; padding:2rem; border-radius:8px;">
        <h3>Nuevo Testimonio</h3>
        <input name="nombre" placeholder="Nombre del cliente" required><br><br>
        <textarea name="comentario" placeholder="Comentario" required></textarea><br><br>
        <input type="date" name="fecha" required><br><br>
        <button type="submit">Guardar</button>
        <button type="button" onclick="cerrarModal()">Cancelar</button>
    </form>
</div>

<script>
function abrirModal() {
    document.getElementById('modalTestimonio').style.display = 'flex';
}
function cerrarModal() {
    document.getElementById('modalTestimonio').style.display = 'none';
}
</script>

<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../views/login.php');
    exit;
}
require_once '../config/db.php';
$db = new DB();
$conn = $db->connect();

$stmt = $conn->query("SELECT * FROM proyecto ORDER BY fecha_inicio DESC");
$proyectos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../views/partials/header.php'; ?>
<?php include '../views/partials/sidebar.php'; ?>

<main>
    <h2>Proyectos</h2>
    <button onclick="abrirModal()">+ Agregar Proyecto</button>

    <table border="1" width="100%">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($proyectos as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['nombre']) ?></td>
                    <td><?= nl2br(htmlspecialchars(substr($p['descripcion'], 0, 100))) ?>...</td>
                    <td><?= $p['fecha_inicio'] ?></td>
                    <td><?= $p['fecha_fin'] ?></td>
                    <td>
                        <a href="editar.php?id=<?= $p['id'] ?>"><img src="../assets/images/edit.png" width="20"></a>
                        <a href="eliminar.php?id=<?= $p['id'] ?>" onclick="return confirm('¿Eliminar este proyecto?')">
                            <img src="../assets/images/delete.png" width="20">
                        </a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</main>

<!-- Modal -->
<div id="modalProyecto" style="display:none; position:fixed; background:#0008; top:0; left:0; width:100%; height:100%; justify-content:center; align-items:center;">
    <form method="POST" action="guardar.php" style="background:white; padding:2rem; border-radius:8px; max-width:500px;">
        <h3>Nuevo Proyecto</h3>
        <input name="nombre" placeholder="Nombre del Proyecto" required><br><br>
        <textarea name="descripcion" placeholder="Descripción" rows="5" required></textarea><br><br>
        <label>Fecha Inicio:</label>
        <input type="date" name="fecha_inicio" required><br><br>
        <label>Fecha Fin:</label>
        <input type="date" name="fecha_fin"><br><br>
        <button type="submit">Guardar</button>
        <button type="button" onclick="cerrarModal()">Cancelar</button>
    </form>
</div>

<script>
function abrirModal() {
    document.getElementById('modalProyecto').style.display = 'flex';
}
function cerrarModal() {
    document.getElementById('modalProyecto').style.display = 'none';
}
</script>

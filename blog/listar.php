<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../views/login.php');
    exit;
}
require_once '../config/db.php';
$db = new DB();
$conn = $db->connect();

$stmt = $conn->query("SELECT * FROM blog ORDER BY fecha DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../views/partials/header.php'; ?>
<?php include '../views/partials/sidebar.php'; ?>

<main>
    <h2>Blog</h2>
    <button onclick="abrirModal()">+ Agregar Artículo</button>

    <table border="1" width="100%">
        <thead>
            <tr>
                <th>Título</th>
                <th>Contenido</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($posts as $post): ?>
                <tr>
                    <td><?= htmlspecialchars($post['titulo']) ?></td>
                    <td><?= nl2br(htmlspecialchars(substr($post['contenido'], 0, 100))) ?>...</td>
                    <td><?= $post['fecha'] ?></td>
                    <td>
                        <a href="editar.php?id=<?= $post['id'] ?>"><img src="../assets/images/edit.png" width="20"></a>
                        <a href="eliminar.php?id=<?= $post['id'] ?>" onclick="return confirm('¿Eliminar esta entrada?')">
                            <img src="../assets/images/delete.png" width="20">
                        </a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</main>

<!-- Modal -->
<div id="modalBlog" style="display:none; position:fixed; background:#0008; top:0; left:0; width:100%; height:100%; justify-content:center; align-items:center;">
    <form method="POST" action="guardar.php" style="background:white; padding:2rem; border-radius:8px; max-width:500px;">
        <h3>Nuevo Artículo</h3>
        <input name="titulo" placeholder="Título del artículo" required><br><br>
        <textarea name="contenido" placeholder="Contenido del artículo" rows="6" required></textarea><br><br>
        <input type="date" name="fecha" required><br><br>
        <button type="submit">Guardar</button>
        <button type="button" onclick="cerrarModal()">Cancelar</button>
    </form>
</div>

<script>
function abrirModal() {
    document.getElementById('modalBlog').style.display = 'flex';
}
function cerrarModal() {
    document.getElementById('modalBlog').style.display = 'none';
}
</script>

<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../views/login.php');
    exit;
}
require_once '../config/db.php';
$db = new DB();
$conn = $db->connect();

// Obtener productos
$stmt = $conn->query("SELECT * FROM productos");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../views/partials/header.php'; ?>
<?php include '../views/partials/sidebar.php'; ?>

<main>
    <h2>Productos</h2>
    <button onclick="abrirModal()">+ Agregar Producto</button>

    <table border="1" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio (S/)</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?= $producto['id'] ?></td>
                    <td><?= $producto['nombre'] ?></td>
                    <td><?= $producto['descripcion'] ?></td>
                    <td><?= number_format($producto['precio'], 2) ?></td>
                    <td>
                        <a href="editar.php?id=<?= $producto['id'] ?>"><img src="../assets/images/edit.png" width="20"></a>
                        <a href="eliminar.php?id=<?= $producto['id'] ?>" onclick="return confirm('¿Eliminar este producto?')">
                            <img src="../assets/images/delete.png" width="20">
                        </a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</main>

<!-- Modal -->
<div id="modalProducto" style="display:none; position:fixed; background:#0008; top:0; left:0; width:100%; height:100%; justify-content:center; align-items:center;">
    <form method="POST" action="guardar.php" style="background:white; padding:2rem; border-radius:8px;">
        <h3>Nuevo Producto</h3>
        <input name="nombre" placeholder="Nombre del producto" required><br><br>
        <textarea name="descripcion" placeholder="Descripción" required></textarea><br><br>
        <input type="number" name="precio" step="0.01" placeholder="Precio (S/)" required><br><br>
        <button type="submit">Guardar</button>
        <button type="button" onclick="cerrarModal()">Cancelar</button>
    </form>
</div>

<script>
function abrirModal() {
    document.getElementById('modalProducto').style.display = 'flex';
}
function cerrarModal() {
    document.getElementById('modalProducto').style.display = 'none';
}
</script>

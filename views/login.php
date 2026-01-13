<?php if (isset($_GET['error'])): ?>
    <div class="error">Correo o contraseña incorrectos.</div>
<?php endif; ?>
<form method="POST" action="../controllers/authController.php">
    <h2>Iniciar Sesión</h2>
    <input type="email" name="correo" placeholder="Correo" required>
    <input type="password" name="contrasena" placeholder="Contraseña" required>
    <button type="submit">Entrar</button>
</form>

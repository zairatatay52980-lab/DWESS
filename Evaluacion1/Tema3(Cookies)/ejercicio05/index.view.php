<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<<<<<<< HEAD
<?php if (!isset($_SESSION["login"])): ?>

=======
>>>>>>> e919779406a5a17c37eaa36c1a8331a77dc2bee8
    <h2>Iniciar sesioon</h2>

    <?php if (isset($error)): ?>
        <p style="color:red;"><?= $error ?></p>
    <?php endif; ?>

    <form action="index.php" method="post">
        <label>Usuario:</label><br>
        <input type="text" name="usuario" required><br><br>

        <label>Contraseña:</label><br>
<<<<<<< HEAD
        <input type="password" name="password" required><br><br>
=======
        <input type="password" name="contraseña" required><br><br>
>>>>>>> e919779406a5a17c37eaa36c1a8331a77dc2bee8

        <input type="submit" value="Entrar">
    </form>

<<<<<<< HEAD
<?php else: ?>

    <h2>Bienvenida, <?= htmlspecialchars($_SESSION["login"]) ?></h2>
    <a href="index.php?logout=1">Cerrar sesion</a>

<?php endif; ?>

=======
>>>>>>> e919779406a5a17c37eaa36c1a8331a77dc2bee8
</body>
</html>
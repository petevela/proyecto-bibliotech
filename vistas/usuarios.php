<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #2c3e50; }
        form { margin-bottom: 20px; }
        input[type="text"], input[type="email"] {
            padding: 8px; width: 250px; margin: 5px 0;
        }
        button {
            padding: 8px 15px; background: #27ae60; color: #fff; border: none;
            cursor: pointer; border-radius: 5px;
        }
        button:hover { background: #219150; }
        table { border-collapse: collapse; width: 60%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #ecf0f1; }
    </style>
</head>
<body>
    <h2>Registrar Usuario</h2>
    <form method="POST" action="">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br>
        <label>Email:</label><br>
        <input type="email" name="email" required><br>
        <button type="submit" name="registrar">Registrar</button>
    </form>

    <h2>Lista de Usuarios</h2>
    <?php if (!empty($usuarios)) : ?>
        <table>
            <tr>
                <th>ID</th><th>Nombre</th><th>Email</th>
            </tr>
            <?php foreach ($usuarios as $usuario) : ?>
                <tr>
                    <td><?= $usuario['id'] ?></td>
                    <td><?= $usuario['nombre'] ?></td>
                    <td><?= $usuario['email'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No hay usuarios registrados.</p>
    <?php endif; ?>
    <p>
    <a href="/index.php">Ir al Inicio</a>
    </p>
</body>
</html>

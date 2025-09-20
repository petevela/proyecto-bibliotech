<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Préstamos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #2c3e50; }
        form { margin-bottom: 20px; }
        select, button { padding: 8px; margin: 5px 0; }
        table { border-collapse: collapse; width: 90%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #ecf0f1; }
        button.devolver {
            background: #c0392b; color: #fff; border: none;
            padding: 5px 10px; cursor: pointer; border-radius: 4px;
        }
        button.devolver:hover { background: #a93226; }
    </style>
</head>
<body>
    <h2>Registrar Préstamo</h2>
    <form method="POST" action="">
        <label>Usuario:</label><br>
        <select name="usuario_id" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($usuarios as $u): ?>
                <option value="<?= $u['id'] ?>"><?= $u['nombre'] ?> (<?= $u['email'] ?>)</option>
            <?php endforeach; ?>
        </select><br>

        <label>Libro:</label><br>
        <select name="libro_id" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($libros as $l): ?>
                <option value="<?= $l['id'] ?>"><?= $l['titulo'] ?></option>
            <?php endforeach; ?>
        </select><br>

        <button type="submit" name="prestar">Prestar</button>
    </form>

    <h2>Lista de Préstamos</h2>
    <?php if (!empty($prestamos)) : ?>
        <table>
            <tr>
                <th>ID</th><th>Usuario</th><th>Libro</th><th>Fecha Préstamo</th><th>Fecha Devolución</th><th>Acción</th>
            </tr>
            <?php foreach ($prestamos as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= $p['usuario'] ?></td>
                    <td><?= $p['libro'] ?></td>
                    <td><?= $p['fecha_prestamo'] ?></td>
                    <td><?= $p['fecha_devolucion'] ?></td>
                    <td>
                        <?php if ($p['fecha_devolucion'] == null): ?>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="prestamo_id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="libro_id" value="<?= $p['libro_id'] ?>">
                                <button type="submit" name="devolver" class="devolver">Devolver Libro</button>
                            </form>
                        <?php else: ?>
                            ✅ Devuelto
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No hay préstamos registrados.</p>
    <?php endif; ?>
</body>
<p>
<a href="/index.php">Ir al Inicio</a>
</p>
</html>


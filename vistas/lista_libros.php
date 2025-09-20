<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Libros</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #2c3e50; }
        form { margin-bottom: 20px; }
        input[type="text"] {
            padding: 8px; width: 300px; margin: 5px 0;
        }
        button {
            padding: 8px 15px; background: #27ae60; color: #fff; border: none;
            cursor: pointer; border-radius: 5px;
        }
        button:hover { background: #219150; }
        table { border-collapse: collapse; width: 80%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #ecf0f1; }
        .btn-eliminar {
            background: #c0392b;
            padding: 5px 10px;
            border-radius: 4px;
            color: white;
            text-decoration: none;
        }
        .btn-eliminar:hover { background: #922b21; }
        .btn-actualizar {
            background: #219150;
            padding: 5px 10px;
            border-radius: 4px;
            color: white;
            text-decoration: none;
        }
        .btn-actualizar:hover { background: lightgreen; }
    </style>
</head>
<body>
    <?php if (empty($objLibro)){ ?>
    <h2>Agregar Libro</h2>
    <form method="POST" action="">
        <label>Título:</label><br>
        <input type="text" name="titulo" required><br>

        <label>Autor:</label><br>
        <select name="autor" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($autor as $a): ?>
                <option value="<?= $a['id'] ?>"><?= $a['nombre'] ?></option>
            <?php endforeach; ?>
        </select><br>

        <label>Categoría:</label><br>
        <select name="categoria" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($categoria as $c): ?>
                <option value="<?= $c['id'] ?>"><?= $c['nombre'] ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit" name="registrarLibro">Agregar Libro</button>
    </form>
     <?php } else { ?>
        <h2>Actualizar Libro</h2>
    <form method="POST" action="">
        <label>Título:</label><br>
        <input type="hidden" name="libro_id" value="<?= $objLibro['id'] ?>"><br>
        <input type="text" name="titulo" value="<?= $objLibro['titulo'] ?>" required><br>

        <label>Autor:</label><br>
        <select name="autor" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($autor as $a): ?>
                <option value="<?= $a['id'] ?>" <?= ($objLibro['autor_id']==$a['id'])?"Selected":"";?>><?= $a['nombre'] ?></option>
            <?php endforeach; ?>
        </select><br>

        <label>Categoría:</label><br>
        <select name="categoria" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($categoria as $c): ?>
                <option value="<?= $c['id'] ?>" <?= ($objLibro['categoria_id']==$c['id'])?"Selected":"";?>><?= $c['nombre'] ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit" name="actualizarLibro">Actualizar Libro</button>
    </form>
     <?php } ?>

    <h2>Lista de Libros</h2>
    <?php if (!empty($libros)): ?>
        <table>
            <tr>
                <th>ID</th><th>Título</th><th>Autor</th><th>Categoría</th><th>Disponible</th><th colspan="2">Acciones</th>
            </tr>
            <?php foreach ($libros as $l): ?>
                <tr>
                    <td><?= $l['id'] ?></td>
                    <td><?= $l['titulo'] ?></td>
                    <td><?= $l['nombre_autor'] ?></td>
                    <td><?= $l['nombre_categoria'] ?></td>
                    <td><?= $l['disponible'] ? "Sí" : "No" ?></td>
                    <td>
                        <a href="?req=1&eliminar=<?= $l['id'] ?>" class="btn-eliminar" onclick="return confirm('¿Seguro que deseas eliminar este libro?')">Eliminar</a>
                    </td>
                    <td>
                        <a href="?req=1&actualizar=<?= $l['id'] ?>" class="btn-actualizar">Actualizar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No hay libros registrados.</p>
    <?php endif; ?>
</body>
<p>
<a href="/index.php">Ir al Inicio</a>
</p>
</html>

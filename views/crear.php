<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Elemento</title>
    <link rel="stylesheet" href="styles/crear.css">
</head>

<body>
    <div class="container">
        <h2>Registrar Nuevo Elemento</h2>

        <form method="post">
            
            <label>
                Tipo de Elemento
                <select name="tipo" required>
                    <option value="">-- Seleccione clasificación --</option>
                    <option value="Artefacto-Antiguo">🏺 Artefacto Antiguo</option>
                    <option value="Forma-Vida">🧬 Forma de Vida</option>
                    <option value="Mineral-Raro">💎 Mineral Raro</option>
                </select>
            </label>

            <br><br>

            <label>
                Nombre
                <input type="text" name="nombre" required>
            </label>

            <br><br>

            <label>
                Planeta de Origen
                <input type="text" name="planetaOrigen" required>
            </label>

            <br><br>

            <label>
                Atributo Especial
                <input type="text" name="atributoEspecial" required>
            </label>

            <br><br>

            <label>
                Nivel Estelar
                <input type="number" name="nivelEstelar" required>
            </label>

            <br><br>

            <button type="submit">Crear Elemento</button>
        </form>

        <br>

        <a href="index.php">Volver</a>
    </div>
</body>
</html>

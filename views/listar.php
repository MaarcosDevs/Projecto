<!DOCTYPE html>
<html lang="es">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Censo Espacial - Consola de Mando</title>
    <link rel="stylesheet" href="styles/listar.css">
</head>


<body>
    <div class="container">
        <h2>⬡ Sistema de Censo Espacial ⬡</h2>


        <div class="control-panel">
            <div class="action-buttons">
                <a href="index.php?accion=crear">➕ Crear Elemento</a>
                <a href="index.php?accion=limpiar">🗑 Vaciar Sesión</a>
            </div>


            <form method="get" action="index.php" class="filter-form">
                <label>
                    Tipo de Filtrado:
                    <select name="tipo">
                        <option value="">-- Todos los Especímenes --</option>
                        <option value="ArtefactoAntiguo">Artefacto Antiguo</option>
                        <option value="FormaDeVida">Forma de Vida</option>
                        <option value="MineralRaro">Mineral Raro</option>
                    </select>
                </label>
                <button type="submit">Ejecutar Filtro</button>
            </form>
        </div>


        <!-- Vista Desktop: Tabla -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Clasificación</th>
                        <th>Identificación</th>
                        <th>Planeta Origen</th>
                        <th>Atributo Especial</th>
                        <th>Nivel Estelar</th>
                        <th>Operaciones</th>
                    </tr>
                </thead>
                <?php foreach ($elementosPagina as $elemento): ?>
                    <tbody>
                        <!-- Ejemplo de datos - Reemplazar con PHP -->
                        <tr>
                            <td><?php
                                if ($elemento instanceof FormaDeVida) {
                                    echo "<p>🧬Forma De Vida</p>";
                                } elseif ($elemento instanceof MineralRaro) {
                                    echo "<p>💎Mineral Raro</p>";
                                } elseif ($elemento instanceof ArtefactoAntiguo) {
                                    echo "<p>🏺Artefacto Antiguo</p>";
                                }
                                ?></td>
                            <td><?= $elemento->getNombre(); ?></td>
                            <td><?= $elemento->getPlanetaOrigen(); ?></td>
                            <td><?php
                                if ($elemento instanceof FormaDeVida) {
                                    echo $elemento->getDieta();
                                } elseif ($elemento instanceof MineralRaro) {
                                    echo $elemento->getDureza();
                                } elseif ($elemento instanceof ArtefactoAntiguo) {
                                    echo $elemento->getAntiguedad();
                                }
                                ?></td>
                            <td>
                                <?php
                                $numero = ($elemento->getNivelEstelar()) * 10 ?>
                                <div class="nivel-estelar">
                                    <div class="nivel-bar">
                                        <div class="nivel-fill"
                                            style="width: <?= $numero ?>%; background: linear-gradient(90deg, <?= ($elemento->getNivelEstelar() < 3) ? '#f80b2e' : '#22c55e' ?>, #10b981);">
                                            </div>
                                        </div>
                                        <span><?= $elemento->getNivelEstelar() ?></span>
                                    </div>
                            </td>
                            <td class="actions">
                                <a href="index.php?accion=reaccionar&id=<?= $elemento->getId() ?>">⚡</a>
                                <a href="index.php?accion=editar&id=<?= $elemento->getId() ?>">✏️</a>
                                <a href="index.php?accion=eliminar&id=<?= $elemento->getId() ?>">❌</a>
                            </td>
                        </tr>
                    </tbody>
                <? endforeach; ?>
            </table>
        </div>
        <!-- Paginación -->
        <div class="pagination">
            <?php if ($pagina > 1): ?>
                <a href="index.php?pagina=<?= $pagina - 1 ?>&tipo=<?= $tipoFiltro ?>">⬅ Anterior</a>
            <?php endif; ?>


            Página <?= $pagina ?> de <?= $totalPaginas ?>


            <?php if ($pagina < $totalPaginas): ?>
                <a href="index.php?pagina=<?= $pagina + 1 ?>&tipo=<?= $tipoFiltro ?>">Siguiente ➡</a>
            <?php endif; ?>
        </div>

        <!-- Sección de Descarga -->
        <div class="download-section">
            <a href="index.php?accion=descargar&formato=json">⬇️ Descargar JSON</a>
            <a href="index.php?accion=descargar&formato=txt">⬇️ Descargar TXT</a>
        </div>
    </div>
</body>


</html>
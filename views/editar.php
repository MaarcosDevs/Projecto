<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Elemento - Sistema de Censo Espacial</title>
    <link rel="stylesheet" href="styles/editar.css">
    <style>

    </style>
</head>
<body>
    <div class="container">
        <h1>Modificación de Elemento</h1>

        <div class="form-panel">
            <form method="post" action="">
                <div class="form-group">
                    <label>
                        Código de Identificación
                        <span class="info-badge">Solo lectura</span>
                    </label>
                    <input type="text" name="id" value="<?=$elemento->getId()?>" readonly>
                    <div class="help-text">Este campo no puede ser modificado</div>
                </div>

                <div class="form-group">
                    <label>Nombre del Elemento</label>
                    <input type="text" name="nombre" value="<?=$elemento->getNombre()?>" required placeholder="Ingrese el nombre del elemento">
                </div>

                <div class="form-group">
                    <label>Planeta de Origen</label>
                    <input type="text" name="planetaOrigen" value="<?=$elemento->getPlanetaOrigen()?>" required placeholder="Ingrese el planeta de origen">
                </div>

                <div class="form-group">
                    <label>Atributo Especial</label>
                    <input type="text" name="atributoEspecial" value="<?php
                                if ($elemento instanceof FormaDeVida) {
                                    echo $elemento->getDieta();
                                } elseif ($elemento instanceof MineralRaro) {
                                    echo $elemento->getDureza();
                                } elseif ($elemento instanceof ArtefactoAntiguo) {
                                    echo $elemento->getAntiguedad();
                                }
                                ?>" required placeholder="Dieta / Dureza / Antigüedad">
                    <div class="help-text">Dieta (Forma de Vida) | Dureza (Mineral) | Antigüedad (Artefacto)</div>
                </div>

                <div class="form-group">
                    <label>Nivel Estelar</label>
                    <input type="number" name="nivelEstelar" value="<?=$elemento->getNivelEstelar()?>"required placeholder="Valor entre 0 y 10">
                    <div class="help-text">Rango: 0 (crítico) - 10 (óptimo)</div>
                </div>

                <div class="form-group">
                    <button type="submit">
                        <span style="position: relative; z-index: 1;">💾 Guardar Cambios</span>
                    </button>
                </div>
            </form>
        </div>

        <div class="navigation">
            <a href="index.php" class="back-link">Volver al listado</a>
        </div>
    </div>
</body>
</html>
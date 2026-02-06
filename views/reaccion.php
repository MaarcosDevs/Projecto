<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reacción - Sistema de Censo Espacial</title>
    <link rel="stylesheet" href="styles/reaccion.css">
    <style>

    </style>
</head>

<body>
    <!-- Ondas de energía -->
    <div class="energy-wave"></div>
    <div class="energy-wave"></div>
    <div class="energy-wave"></div>

    <!-- Partículas flotantes -->
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>

    <div class="container">
        <h2>Reacción del Elemento</h2>

        <div class="reaction-panel">
            <div class="corner corner-tl"></div>
            <div class="corner corner-tr"></div>
            <div class="corner corner-bl"></div>
            <div class="corner corner-br"></div>
            <div class="scan-line"></div>

            <div class="element-info">
                <!-- Ejemplo con Artefacto Antiguo - Cambiar según el tipo -->
                <div class="element-type type-artefacto">
                    <?php
                    if ($elemento instanceof FormaDeVida) {
                        echo "<p>🧬Forma De Vida</p>";
                    } elseif ($elemento instanceof MineralRaro) {
                        echo "<p>💎Mineral Raro</p>";
                    } elseif ($elemento instanceof ArtefactoAntiguo) {
                        echo "<p>🏺Artefacto Antiguo</p>";
                    }
                    ?>
                </div>
                <div class="element-name">
                    <?= $elemento->getNombre(); ?>
                </div>
            </div>

            <div class="divider"></div>

            <div class="reaction-message">
                <p>
                    <?php
                    // número aleatorio de 0 a 4
                    $numero = rand(0, 4);

                    if ($elemento instanceof FormaDeVida) {
                        if ($numero == 0) {
                            echo "Imagina una forma de vida alienígena descubierta en un planeta lejano. Describe con detalle su apariencia física, sus adaptaciones únicas al ambiente del planeta, su alimentación, sistema de reproducción y comportamiento social. Incluye también cómo interactúa con otras especies locales y cómo percibe su entorno, con referencias a posibles colores, texturas y estructuras anatómicas poco convencionales.";
                        } elseif ($numero == 1) {
                            echo "Crea un relato largo sobre una civilización de formas de vida inteligentes en un planeta desconocido. Describe su sociedad, costumbres, lenguaje, tecnología y rituales. Incluye conflictos internos o externos con otras especies, desafíos de supervivencia y cómo su biología influye en su cultura y forma de vida diaria. Añade detalles sensoriales y emocionales para que el lector pueda imaginar la vida de estos seres alienígenas con profundidad.";
                        } elseif ($numero == 2) {
                            echo "Genera una descripción extensa de la ecología de una especie de forma de vida en un ecosistema extraterrestre. Explica su hábitat natural, las relaciones con otras especies, su cadena alimentaria, patrones migratorios, estrategias de defensa y supervivencia. Incluye aspectos del clima, geografía, atmósfera y cómo estos factores afectan su evolución y comportamiento.";
                        } elseif ($numero == 3) {
                            echo "Escribe un escenario detallado en el que un equipo de exploradores humanos descubre una forma de vida alienígena por primera vez. Describe cómo se comunica, cómo reacciona ante la presencia humana, sus señales de alerta, posibles peligros y curiosidades. Incluye la perspectiva de los exploradores, la impresión que les causa su biología y comportamiento, y cómo documentan científicamente este hallazgo.";
                        } else {
                            echo "Crea un informe científico ficticio sobre una forma de vida recién descubierta en un planeta remoto. Incluye su clasificación taxonómica, estructura genética, adaptación biológica al ambiente, metabolismo y capacidades especiales. Describe experimentos imaginarios, análisis de ADN, hipótesis de evolución y posibles aplicaciones o riesgos para la vida humana.";
                        }
                    } elseif ($elemento instanceof MineralRaro) {
                        if ($numero == 0) {
                            echo "Imagina un mineral raro recién descubierto en un planeta remoto. Describe con detalle su apariencia: color, textura, forma, brillo y cualquier característica inusual. Explica cómo se formó geológicamente, su composición química y cualquier propiedad especial que lo haga único, como luminescencia, magnetismo o reacción a diferentes atmósferas. Añade cómo los exploradores o científicos lo estudian y catalogan.";
                        } elseif ($numero == 1) {
                            echo "Crea un informe científico extenso sobre un mineral raro con propiedades extraordinarias. Describe cómo puede afectar a la tecnología, la medicina o la energía de los colonos espaciales. Incluye experimentos imaginarios, métodos de extracción y posibles riesgos al manipularlo. Detalla también su dureza, reactividad y comportamiento en condiciones extremas de temperatura, presión o radiación.";
                        } elseif ($numero == 2) {
                            echo "Escribe una narrativa larga sobre un mineral raro que ha sido objeto de leyendas en civilizaciones humanas o alienígenas. Describe cómo se ha utilizado en rituales, objetos de poder, comercio o protección. Incluye mitos sobre su origen, descubrimientos históricos y cómo las personas o especies lo valoran, desde un punto de vista cultural, simbólico y místico.";
                        } elseif ($numero == 3) {
                            echo "Genera una descripción detallada del entorno donde se encuentra un mineral raro. Explica el planeta o región geográfica, condiciones del suelo, clima, atmósfera y otras formaciones minerales cercanas. Describe cómo el mineral interactúa con su entorno: erosión, minerales vecinos, vida vegetal o animal que dependa de él, y cómo su presencia afecta la geología y ecología local.";
                        } else {
                            echo "Crea un informe imaginario sobre posibles aplicaciones futuristas de un mineral raro. Describe cómo su extracción, manipulación o integración en tecnología avanzada podría afectar la vida humana o alienígena, incluyendo riesgos, experimentos y descubrimientos inesperados.";
                        }
                    } elseif ($elemento instanceof ArtefactoAntiguo) {
                        if ($numero == 0) {
                            echo "Imagina un artefacto antiguo encontrado en ruinas de un planeta lejano. Describe su aspecto físico, materiales, símbolos grabados, desgaste por el tiempo y cualquier mecanismo oculto que pueda tener. Incluye cómo los exploradores o arqueólogos lo descubren y catalogan.";
                        } elseif ($numero == 1) {
                            echo "Crea una historia detallada sobre la civilización que creó el artefacto antiguo. Describe su cultura, tecnología, creencias y rituales, y cómo este objeto reflejaba su sociedad. Incluye la historia de su pérdida y redescubrimiento por exploradores espaciales.";
                        } elseif ($numero == 2) {
                            echo "Genera un informe científico y arqueológico sobre un artefacto antiguo. Explica su composición, datación, métodos de fabricación, posibles funciones y significados simbólicos. Añade teorías sobre su uso en la vida diaria o ceremonial de su civilización original.";
                        } elseif ($numero == 3) {
                            echo "Escribe un escenario en el que un equipo de exploradores humanos interactúa con el artefacto antiguo. Describe cómo lo estudian, los peligros que podrían encontrar, las curiosidades que despierta y cómo documentan su investigación para futuras generaciones.";
                        } else {
                            echo "Crea un relato sobre los posibles efectos futuristas o mágicos del artefacto antiguo. Describe cómo podría interactuar con la tecnología moderna o la vida humana/aliena, incluyendo riesgos, descubrimientos inesperados y posibles aplicaciones extraordinarias.";
                        }
                    }
                    ?>
                </p>
            </div>


            <div class="navigation">
                <a href="index.php" class="back-link">
                    <span>⬅ Volver al Listado</span>
                </a>
            </div>
        </div>

        <script>
            // Efecto de texto dinámico (opcional)
            document.addEventListener('DOMContentLoaded', function() {
                const message = document.querySelector('.reaction-message p');
                if (message) {
                    const text = message.textContent;
                    message.textContent = '';
                    let index = 0;

                    const typeWriter = setInterval(() => {
                        if (index < text.length) {
                            message.textContent += text.charAt(index);
                            index++;
                        } else {
                            clearInterval(typeWriter);
                        }
                    }, 20); // Velocidad del efecto typing
                }
            });
        </script>
</body>

</html>
<?php
class Controlador
{

    private $gestor;

    public function __construct($gestorFuera)
    {
        $this->gestor = $gestorFuera;
    }

    public function index()
    {

        $porPagina = 5;
        $tipoFiltro = $_GET['tipo'] ?? '';
        $pagina = $_GET['pagina'] ?? 1;
        $pagina = (int)$pagina;

        $elementos = $this->gestor->ObtenerTodos();

        if ($tipoFiltro) {

            $elementos = array_filter($elementos, function ($elementoTarget) use ($tipoFiltro) {
                return get_class($elementoTarget) === $tipoFiltro;
            });
        }

        $totalElementos = count($elementos);
        $totalPaginas = ceil($totalElementos / $porPagina);

        $inicio = ($pagina - 1) * $porPagina;

        $elementosPagina = array_slice($elementos, $inicio, $porPagina);

        include "views/listar.php";
    }

    public function crear()
    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = uniqid();
            $nuevo = null;
            if ($_POST['nivelEstelar'] > 10 || $_POST['nivelEstelar'] < 0) {
                echo
                "<script>
                alert('⚠️ El nivel estelar no puede ser mayor que 10 o menor que 0');
                window.location.href = 'index.php';
                </script>";
                header("Location: index.php");
                exit;
            }
            switch ($_POST['tipo']) {

                case 'Artefacto-Antiguo':
                    $nuevo = new ArtefactoAntiguo(
                        $id,
                        $_POST['nombre'],
                        $_POST['planetaOrigen'],
                        $_POST['nivelEstelar'],
                        $_POST['atributoEspecial']
                    );
                    break;

                case 'Forma-Vida':
                    $nuevo = new FormaDeVida(
                        $id,
                        $_POST['nombre'],
                        $_POST['planetaOrigen'],
                        $_POST['nivelEstelar'],
                        $_POST['atributoEspecial']
                    );
                    break;

                case 'Mineral-Raro':
                    $nuevo = new MineralRaro(
                        $id,
                        $_POST['nombre'],
                        $_POST['planetaOrigen'],
                        $_POST['nivelEstelar'],
                        $_POST['atributoEspecial']
                    );
                    break;
            }

            if ($nuevo === null) {
                echo "Tipo de elemento no válido";
                exit;
            }

            $this->gestor->Guardar($nuevo);

            header("Location: index.php");
            exit;
        }

        include "views/crear.php";
    }

    public function editar()
    {

        $id = $_GET['id'] ?? null;
        $elemento = $this->gestor->Buscar($id);

        if (!$elemento) {
            echo "Elemento no encontrado";
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if ($_POST['nivelEstelar'] > 10 || $_POST['nivelEstelar'] < 0) {
                echo
                "<script>
                alert('⚠️ El nivel estelar no puede ser mayor que 10 o menor que 0');
                window.location.href = 'index.php';
                </script>";
                header("Location: editar.php");
                exit;
            }
            $this->gestor->Editar(
                $_POST['id'],
                $_POST['nombre'],
                $_POST['planetaOrigen'],
                $_POST['nivelEstelar'],
                $_POST['atributoEspecial']
            );

            header("Location: index.php");
            exit;
        }

        include "views/editar.php";
    }

    public function eliminar()
    {

        $id = $_GET['id'] ?? null;

        if ($id) {
            $this->gestor->Eliminar($id);
        }

        header("Location: index.php");
        exit;
        include "views/eliminar.php";
    }

    public function limpiarSesion()
    {

        $_SESSION['Censo'] = [];
        header("Location: index.php");
        exit;
    }
    //Reacciono de diferente forma depende de que objeto sea
    public function reaccionar()
    {

        $id = $_GET['id'] ?? null;
        $elemento = $this->gestor->Buscar($id);

        if (!$elemento) {
            echo "Elemento no encontrado";
            exit;
        }

        $mensaje = $elemento->reaccionar();

        include "views/reaccion.php";
    }
    // funcion para descargar a JSON
    public function descargarJSON()
    {
        $array = $this->gestor->ObtenerTodos();
        $datos = []; // Solo una vez al inicio

        foreach ($array as $elementos) {
            // Determinar atributo especial según clase
            if ($elementos instanceof FormaDeVida) {
                $atributoEspecial = $elementos->getDieta();
            } elseif ($elementos instanceof MineralRaro) {
                $atributoEspecial = $elementos->getDureza();
            } elseif ($elementos instanceof ArtefactoAntiguo) {
                $atributoEspecial = $elementos->getAntiguedad();
            } else {
                $atributoEspecial = null;
            }

            // Agregar datos al array
            $datos[] = [
                'id' => $elementos->getId(),
                'nombre' => $elementos->getNombre(),
                'tipo' => get_class($elementos),
                'planeta' => $elementos->getPlanetaOrigen(),
                'AtributoEspecial' => $atributoEspecial,
                'nivel' => $elementos->getNivelEstelar()
            ];
        }

        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="elementos.json"');

        echo json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}

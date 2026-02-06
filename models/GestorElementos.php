<?php

class GestorElementos implements iGestor
{

    function __construct()
    {
        if (!isset($_SESSION['Censo'])) {
            $_SESSION['Censo'] = [];
        }
    }

    function ObtenerTodos()
    {
        return $_SESSION['Censo'];
    }

    function Guardar($nuevaEntidad)
    {
        $_SESSION['Censo'][] = $nuevaEntidad;
    }

    function Buscar($id)
    {
        foreach ($_SESSION['Censo'] as $cliente) {
            if ($cliente->getId() == $id) {
                return $cliente;
            }
        }
        return null;
    }

    function Editar($id, $nombre, $planetaOrigen, $nivelEstelar, $atributoEspecial = null)
    {
        foreach ($_SESSION['Censo'] as $cliente) {
            if ($cliente->getId() == $id) {
                // Campos comunes
                $cliente->setNombre($nombre);
                $cliente->setPlanetaOrigen($planetaOrigen);
                $cliente->setNivelEstelar($nivelEstelar);

                if ($cliente instanceof FormaDeVida) {
                    $cliente->setDieta($atributoEspecial);
                } elseif ($cliente instanceof MineralRaro) {
                    $cliente->setDureza($atributoEspecial);
                } elseif ($cliente instanceof ArtefactoAntiguo) {
                    $cliente->setAntiguedad($atributoEspecial);
                }
            }
        }
    }


    function Eliminar($id)
    {
        foreach ($_SESSION['Censo'] as $index => $cliente) {
            if ($cliente->getId() == $id) {
                unset($_SESSION['Censo'][$index]);
                $_SESSION['Censo'] = array_values($_SESSION['Censo']);
            }
        }
    }
    //Funcion para iInteractuable

    public function reaccionar()
    {
        echo "Sonido que despues pulire";
    }

    //Funciones para iGestor


}

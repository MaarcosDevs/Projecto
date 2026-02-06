<?php

class FormaDeVida extends EntidadEstelar
{
    private $dieta;
    public function __construct($id,$nombre,$planetaOrigen,$nivelEstelar,$dieta) {
        parent::__construct($id, $nombre, $planetaOrigen, $nivelEstelar);
        $this->dieta = $dieta;
    }

    public function reaccionar()
    {
        return "Emite un pulso electromagnético ⚡";
    }

    public function getDieta()
    {
        return $this->dieta;
    }

    public function setDieta($dieta)
    {
        $this->dieta = $dieta;
    }
}

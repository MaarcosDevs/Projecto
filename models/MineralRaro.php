<?php

class MineralRaro extends EntidadEstelar
{
    private $dureza;
    public function __construct($id,$nombre,$planetaOrigen,$nivelEstelar,$dureza) {
        parent::__construct($id, $nombre, $planetaOrigen, $nivelEstelar);
        $this->dureza = $dureza;
    }

    public function reaccionar()
    {
        return "Brilla con intensidad azulada 💎";
    }

    public function getDureza()
    {
        return $this->dureza;
    }

    public function setDureza($dureza)
    {
        $this->dureza = $dureza;
    }
}

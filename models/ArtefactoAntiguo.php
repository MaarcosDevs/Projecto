<?php
class ArtefactoAntiguo extends EntidadEstelar
{
    private $antiguedad;

    function __construct($id, $nombre, $planetaOrigen, $nivelEstelar, $antiguedad)
    {
        parent::__construct($id, $nombre, $planetaOrigen, $nivelEstelar);
        $this->antiguedad = $antiguedad;
    }

    public function reaccionar()
    {
        return "Reproduce un mensaje en una lengua muerta✨";
    }

    public function getAntiguedad()
    {
        return $this->antiguedad;
    }

    public function setAntiguedad($antiguedad)
    {
        $this->antiguedad = $antiguedad;
    }
}

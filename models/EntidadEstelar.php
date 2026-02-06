<?php
abstract class EntidadEstelar implements iInteractuable
{
    protected $id;
    protected $nombre;
    protected $planetaOrigen;
    protected $nivelEstelar;

    //Constructor
    function __construct($id, $nombre, $planetaOrigen, $nivelEstelar)
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->planetaOrigen = $planetaOrigen;
        $this->nivelEstelar = $nivelEstelar;
    }

    //Getters

    public function getId()
    {
        return $this->id;
    }
    public function getNombre()
    {
        return $this->nombre;
    }
    public function getPlanetaOrigen()
    {
        return $this->planetaOrigen;
    }
    public function getNivelEstelar()
    {
        return $this->nivelEstelar;
    }

    //Setters

    public function setId($idNuevo)
    {
        $this->id = $idNuevo;
    }
    public function setNombre($nombreNuevo)
    {
        $this->nombre = $nombreNuevo;
    }
    public function setPlanetaOrigen($planetaOrigenNuevo)
    {
        $this->planetaOrigen = $planetaOrigenNuevo;
    }
    public function setNivelEstelar($nivelEstelarNuevo)
    {
        $this->nivelEstelar = $nivelEstelarNuevo;
    }

    // funcion reaccionar , con el abstact obligo a que las hijas tengan el metodo reaccionar y que sea de tipado string.
    abstract public function reaccionar();
}

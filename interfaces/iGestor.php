<?php
interface iGestor {
    public function ObtenerTodos();
    public function Guardar($nuevaEntidad);
    public function Eliminar($id);
}

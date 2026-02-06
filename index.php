<?php
require_once 'autoloader.php';
session_start();

$miGestorSesiones = new GestorElementos();
$controller = new Controlador($miGestorSesiones);

$accion = $_GET['accion'] ?? 'index';
$id = $_GET['id'] ?? null;

switch ($accion) {
    case 'crear':
        $controller->crear();
        break;
    case 'editar':
        $controller->editar();
        break;
    case 'eliminar':
        $controller->eliminar();
        break;
    case 'limpiar':
        $controller->limpiarSesion();
        break;
    case 'reaccionar':
        $controller->reaccionar();
        break;
    case 'descargar':
        $controller->descargarJSON();
        break;
    default:
        $controller->index();
}

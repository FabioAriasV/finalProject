<?php
require_once "controladores/plantilla.controlador.php";
require_once "controladores/usuarios.controlador.php";
require_once "controladores/productos.controlador.php";
require_once "controladores/venta.controlador.php";

require_once "modelos/usuarios.modelos.php";
require_once "modelos/productos.modelos.php";
require_once "modelos/venta.modelos.php";
$plantilla = new ControladorPlantilla();
$plantilla -> ctrPlantilla();
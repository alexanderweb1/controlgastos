<?php
// Controladores
require_once "controladores/ctrlPrincipal.php";
require_once "controladores/ctrlUsurios.php";
require_once "controladores/ctrlIngresos.php";
require_once "controladores/ctrlGastos.php";
require_once "controladores/ctrlPrestamos.php";



// Modelos
require_once "modelos/mdlIngreso.php";
require_once "modelos/mdlUsuario.php";
require_once "modelos/mdlGastos.php";
require_once "modelos/mdlPrestamo.php";


// A medida que creas los de Control de Gastos, los vas agregando aquí:
// require_once "controladores/ctrlIngresos.php";
// require_once "modelos/mdlIngreso.php";
// require_once "controladores/ctrlGastos.php";
// require_once "modelos/mdlGasto.php";

$objPrincipal = new Principal();
$objPrincipal->ctrlPrincipal();

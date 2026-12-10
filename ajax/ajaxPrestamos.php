<?php
require_once "../modelos/mdlPrestamo.php";
require_once "../controladores/ctrlPrestamos.php";

class prestamosAjax
{
    public $id_prestamo;

    public function traerDatosPrestamo()
    {
        $id = $this->id_prestamo;
        $respuesta = controladorPrestamo::ctrlCargarPrestamos("id_prestamo", $id);
        echo json_encode($respuesta);
    }

    public function eliminarPrestamo()
    {
        $id = $this->id_prestamo;
        $respuesta = modeloPrestamo::eliminarPrestamo($id);
        echo json_encode($respuesta == "OK" ? 1 : 0);
    }
}

if (isset($_POST["id_prestamo"]) && isset($_POST["operacion"])) {
    $objPrestamosAjax = new prestamosAjax();
    $objPrestamosAjax->id_prestamo = $_POST["id_prestamo"];

    switch ($_POST["operacion"]) {
        case "editar":
            $objPrestamosAjax->traerDatosPrestamo();
            break;
        case "eliminar":
            $objPrestamosAjax->eliminarPrestamo();
            break;
    }
}

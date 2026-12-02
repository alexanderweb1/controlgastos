<?php
require_once "../modelos/mdlGastos.php";
require_once "../controladores/ctrlGastos.php";


class gastosAjax
{
    public $id_gasto;

    public function traerDatosGasto()
    {
        $parametros = False;
        $id = $this->id_gasto;
        $respuestaG = ControladorGasto::ctrlCargarDatosGastos($parametros, $id);
        echo json_encode($respuestaG);
    }
    public function eliminarGasto()
    {
        $id = $this->id_gasto;
        $respuesta = ControladorGasto::ctrlEliminarGasto($id);
        echo json_encode($respuesta);
    }
}
if (isset($_POST["id_gasto"])) {
    $objGastoAjax = new gastosAjax();
    $objGastoAjax->id_gasto = $_POST["id_gasto"];
    switch ($_POST['operacion']) {
        case 'editar':
            $objGastoAjax->traerDatosGasto();
            break;
        case 'eliminar':
            $objGastoAjax->eliminarGasto();
            break;
    }
}

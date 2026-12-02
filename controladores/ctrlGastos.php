<?php

class controladorGasto
{
    public static function ctrlSumarGastos()
    {
        return modeloGasto::sumarGastos();
    }

    public static function ctrlCargarDatosGastos($item = null, $valor = null)
    {
        return modeloGasto::traerDatosGastos($item, $valor);
    }

    public function ctrlGuardarGasto()
    {
        if (
            isset($_POST["descripcion"]) &&
            isset($_POST["categoria"]) &&
            isset($_POST["monto"]) &&
            isset($_POST["fecha"])
        ) {
            $datos = array(
                "descripcion" => $_POST["descripcion"],
                "categoria"   => $_POST["categoria"],
                "monto"       => $_POST["monto"],
                "fecha"       => $_POST["fecha"]
            );

            $res = modeloGasto::guardarGasto($datos);

            if ($res == "OK") {
                echo '<script>
                        Swal.fire({
                            icon: "success",
                            title: "¡Gasto guardado correctamente!",
                            showConfirmButton: true,
                            confirmButtonText: "Cerrar"
                        }).then(function(result){
                            if(result.value){
                                window.location = "gastos";
                            }
                        });
                      </script>';
            } else {
                echo '<script>
                        Swal.fire({
                            icon: "error",
                            title: "¡No se pudo guardar el Gasto!",
                            showConfirmButton: true,
                            confirmButtonText: "Cerrar"
                        }).then(function(result){
                            if(result.value){
                                window.location = "gastos";
                            }
                        });
                      </script>';
            }
        }
    }

    public function ctrlActualizarDatosGasto()
    {
        if (
            isset($_POST['editarDescripcion']) && isset($_POST['editarCategoria']) && isset($_POST['editarMonto']) &&
            isset($_POST['editarFecha'])
        ) {
            $data = array(
                'id_gasto' => (int) $_POST['id_gasto'],
                'descripcion' => $_POST['editarDescripcion'],
                'categoria' => $_POST['editarCategoria'],
                'monto' => $_POST['editarMonto'],
                'fecha' => $_POST['editarFecha'],
            );
            $res = modeloGasto::editarGastos($data);

            if ($res == "OK") {
                echo '<script>
                        Swal.fire({
                            icon:"success",
                            title: "¡Datos de Gastos Actualizados Correctamente...!",
                            showConfirmButton: true,
                            confirmButtonText: "Cerrar"
                        }).then(function(result){
                            if(result.value){
                                window.location= "gastos";
                            }
                        })
                      </script>
                    ';
            } else {
                echo '<script>
                        Swal.fire({
                            icon:"error",
                            title: "¡Datos de Gastos no se pueden ser actualizados!",
                            showConfirmButton: true,
                            confirmButtonText: "Cerrar"
                        }).then(function(result){
                            if(result.value){
                                window.location= "gastos";
                            }
                        })
                      </script>
                ';
            }
        }
    }

    public static function ctrlEliminarGasto($id)
    {
        $res = modeloGasto::eliminarGasto((int)$id);
        return $res;
    }
}

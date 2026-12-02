<?php

class controladorIngreso
{
    public static function ctrlSumarIngresos()
    {
        return modeloIngreso::sumarIngresos();
    }

    public static function ctrlCargarDatosIngresos($item = null, $valor = null)
    {
        return modeloIngreso::traerDatosIngresos($item, $valor);
    }

    public function ctrlGuardarIngreso()
    {
        if (
            isset($_POST["descripcion"]) &&
            isset($_POST["categoria"]) &&
            isset($_POST["monto"]) &&
            isset($_POST["responsable"]) &&
            isset($_POST["fecha"])
        ) {
            $datos = array(
                "descripcion" => $_POST["descripcion"],
                "categoria"   => $_POST["categoria"],
                "monto"       => $_POST["monto"],
                "responsable" => $_POST["responsable"],
                "fecha"       => $_POST["fecha"]
            );

            $res = modeloIngreso::guardarIngreso($datos);

            if ($res == "OK") {
                echo '<script>
                        Swal.fire({
                            icon: "success",
                            title: "¡Ingreso guardado correctamente!",
                            showConfirmButton: true,
                            confirmButtonText: "Cerrar"
                        }).then(function(result){
                            if(result.value){
                                window.location = "ingresos";
                            }
                        });
                      </script>';
            } else {
                echo '<script>
                        Swal.fire({
                            icon: "error",
                            title: "¡No se pudo guardar el ingreso!",
                            showConfirmButton: true,
                            confirmButtonText: "Cerrar"
                        }).then(function(result){
                            if(result.value){
                                window.location = "ingresos";
                            }
                        });
                      </script>';
            }
        }
    }

    public function ctrlActualizarDatosIngreso()
    {
        if (
            isset($_POST['editarDescripcion']) && isset($_POST['editarCategoria']) && isset($_POST['editarMonto']) && isset($_POST['editarResponsable']) && isset($_POST['editarFecha'])
        ) {
            $data = array(
                'id_ingreso' => (int) $_POST['id_ingreso'],
                'descripcion' => $_POST['editarDescripcion'],
                'categoria' => $_POST['editarCategoria'],
                'monto' => $_POST['editarMonto'],
                'responsable' => $_POST['editarResponsable'],
                'fecha' => $_POST['editarFecha'],
            );
            $res = modeloIngreso::editarIngreso($data);

            if ($res == "OK") {
                echo '<script>
                        Swal.fire({
                            icon:"success",
                            title: "¡Datos de Ingresos Actualizados Correctamente...!",
                            showConfirmButton: true,
                            confirmButtonText: "Cerrar"
                        }).then(function(result){
                            if(result.value){
                                window.location= "ingresos";
                            }
                        })
                      </script>
                    ';
            } else {
                echo '<script>
                        Swal.fire({
                            icon:"error",
                            title: "¡Datos de Ingresos no se pueden ser actualizados!",
                            showConfirmButton: true,
                            confirmButtonText: "Cerrar"
                        }).then(function(result){
                            if(result.value){
                                window.location= "ingresos";
                            }
                        })
                      </script>
                ';
            }
        }
    }

    public static function ctrlEliminarIngreso($id)
    {
        $res = modeloIngreso::eliminarIngreso((int)$id);
        return $res;
    }
}

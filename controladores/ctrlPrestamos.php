<?php

class controladorPrestamo
{
    public static function ctrlCargarPrestamos($item = null, $valor = null)
    {
        return modeloPrestamo::traerPrestamos($item, $valor);
    }

    //sumar para las targetas
    public static function ctrlSumarPendientes()
    {
        return modeloPrestamo::sumarPendientes();
    }

    public static function ctrlSumarPendientesCuenta()
    {
        return modeloPrestamo::sumarPendientesCuenta();
    }

    public static function ctrlSumarPendientesFisico()
    {
        return modeloPrestamo::sumarPendientesFisico();
    }


    private function alertaRedirigir($icono, $titulo, $texto = "")
    {
        $textoJs = $texto !== "" ? ', text: ' . json_encode($texto) : '';
        echo '<script>
                Swal.fire({
                    icon: ' . json_encode($icono) . ',
                    title: ' . json_encode($titulo) . '
                    ' . $textoJs . ',
                    showConfirmButton: true,
                    confirmButtonText: "Cerrar"
                }).then(function(result){
                    if(result.value){
                        window.location = "prestamos";
                    }
                });
              </script>';
    }

    public function ctrlGuardarPrestamo()
    {
        if (
            isset($_POST["nuevaPersonaPrestamo"]) &&
            isset($_POST["nuevaDescripcionPrestamo"]) &&
            isset($_POST["nuevoMontoPrestamo"]) &&
            isset($_POST["nuevoOrigenPrestamo"]) &&
            isset($_POST["nuevaFechaPrestamo"])
        ) {
            $datos = array(
                "persona"        => trim($_POST["nuevaPersonaPrestamo"]),
                "descripcion"    => trim($_POST["nuevaDescripcionPrestamo"]),
                "monto"          => $_POST["nuevoMontoPrestamo"],
                "origen"         => $_POST["nuevoOrigenPrestamo"] ?? "Cuenta",
                "fecha_prestamo" => $_POST["nuevaFechaPrestamo"]
            );

            $res = modeloPrestamo::guardarPrestamo($datos);
            if ($res == "OK") {
                $this->alertaRedirigir("success", "¡Préstamo anotado como Pendiente!");
            }
        }
    }

    public function ctrlEditarPrestamo()
    {
        if (
            isset($_POST["idPrestamoEditar"]) &&
            isset($_POST["editarPersonaPrestamo"]) &&
            isset($_POST["editarDescripcionPrestamo"]) &&
            isset($_POST["editarMontoPrestamo"]) &&
            isset($_POST["editarFechaPrestamo"])
        ) {
            $datos = array(
                "id_prestamo"    => (int) $_POST["idPrestamoEditar"],
                "persona"        => trim($_POST["editarPersonaPrestamo"]),
                "descripcion"    => trim($_POST["editarDescripcionPrestamo"]),
                "monto"          => $_POST["editarMontoPrestamo"],
                "origen"         => $_POST["editarOrigenPrestamo"] ?? "Cuenta",
                "fecha_prestamo" => $_POST["editarFechaPrestamo"]
            );

            $res = modeloPrestamo::editarPrestamo($datos);
            if ($res == "OK") {
                $this->alertaRedirigir("success", "¡Préstamo actualizado!");
            }
        }
    }

    public function ctrlEliminarPrestamo()
    {
        if (isset($_POST["idPrestamoEliminar"])) {
            $id = (int) $_POST["idPrestamoEliminar"];
            $res = modeloPrestamo::eliminarPrestamo($id);

            if ($res == "OK") {
                $this->alertaRedirigir("success", "¡Registro eliminado!");
            }
        }
    }

    public function ctrlPagarPrestamo()
    {
        if (isset($_POST["idPrestamoPagar"])) {
            $id = (int) $_POST["idPrestamoPagar"];
            $res = modeloPrestamo::marcarPagado($id);

            if ($res == "OK") {
                $this->alertaRedirigir("success", "¡Marcado como Pagado!", "Queda anotado como cobrado.");
            }
        }
    }

    public function ctrlPagarFisicoPrestamo()
    {
        if (isset($_POST["idPrestamoFisico"])) {
            $id = (int) $_POST["idPrestamoFisico"];
            $res = modeloPrestamo::marcarPagadoFisico($id);

            if ($res == "OK") {
                $this->alertaRedirigir(
                    "success",
                    "¡Marcado como Pagado en físico!",
                    "Queda en el historial sin afectar Ingresos ni la cuenta."
                );
            }
        }
    }


    public function ctrlPasarAIngreso()
    {
        if (isset($_POST["idPrestamoIngreso"])) {
            $id = (int) $_POST["idPrestamoIngreso"];
            $res = modeloPrestamo::pasarAIngreso($id);

            if ($res == "OK") {
                $this->alertaRedirigir("success", "¡Pasado a Ingresos!", "El monto ya se registró en ingresos.");
            } elseif ($res == "YaPasado") {
                $this->alertaRedirigir("info", "Este préstamo ya había sido pasado a ingresos.");
            }
        }
    }
}

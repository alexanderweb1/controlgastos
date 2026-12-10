<?php

require_once "conexion.php";

class modeloPrestamo
{
    public static function traerPrestamos($item = null, $valor = null)
    {
        if ($item != null) {
            $stmt = conexion::conectar()->prepare("SELECT * FROM prestamos WHERE $item = :valor ORDER BY id_prestamo DESC");
            $stmt->bindParam(":valor", $valor, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $stmt = conexion::conectar()->prepare("SELECT * FROM prestamos ORDER BY id_prestamo DESC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    public static function guardarPrestamo($datos)
    {
        $stmt = conexion::conectar()->prepare(
            "INSERT INTO prestamos (persona, descripcion, monto, origen, fecha_prestamo, fecha_pago, estado, medio_pago, pasado_a_ingreso)
             VALUES (:persona, :descripcion, :monto, :origen, :fecha_prestamo, NULL, 'Pendiente', NULL, 0)"
        );
        $stmt->bindParam(":persona", $datos["persona"], PDO::PARAM_STR);
        $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
        $stmt->bindParam(":monto", $datos["monto"], PDO::PARAM_STR);
        $stmt->bindParam(":origen", $datos["origen"], PDO::PARAM_STR);
        $stmt->bindParam(":fecha_prestamo", $datos["fecha_prestamo"], PDO::PARAM_STR);

        return $stmt->execute() ? "OK" : "Error";
    }

    public static function editarPrestamo($datos)
    {
        $stmt = conexion::conectar()->prepare(
            "UPDATE prestamos
             SET persona = :persona,
                 descripcion = :descripcion,
                 monto = :monto,
                 origen = :origen,
                 fecha_prestamo = :fecha_prestamo
             WHERE id_prestamo = :id_prestamo"
        );
        $stmt->bindParam(":persona", $datos["persona"], PDO::PARAM_STR);
        $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
        $stmt->bindParam(":monto", $datos["monto"], PDO::PARAM_STR);
        $stmt->bindParam(":origen", $datos["origen"], PDO::PARAM_STR);
        $stmt->bindParam(":fecha_prestamo", $datos["fecha_prestamo"], PDO::PARAM_STR);
        $stmt->bindParam(":id_prestamo", $datos["id_prestamo"], PDO::PARAM_INT);

        return $stmt->execute() ? "OK" : "Error";
    }

    public static function eliminarPrestamo($idPrestamo)
    {
        $stmt = conexion::conectar()->prepare("DELETE FROM prestamos WHERE id_prestamo = :id_prestamo");
        $stmt->bindParam(":id_prestamo", $idPrestamo, PDO::PARAM_INT);

        return $stmt->execute() ? "OK" : "Error";
    }

    public static function marcarPagado($idPrestamo)
    {
        $fechaHoy = date("Y-m-d");
        $stmt = conexion::conectar()->prepare(
            "UPDATE prestamos
             SET estado = 'Pagado',
                 fecha_pago = COALESCE(fecha_pago, :fecha_pago)
             WHERE id_prestamo = :id_prestamo"
        );
        $stmt->bindParam(":fecha_pago", $fechaHoy, PDO::PARAM_STR);
        $stmt->bindParam(":id_prestamo", $idPrestamo, PDO::PARAM_INT);

        return $stmt->execute() ? "OK" : "Error";
    }

    public static function pasarAIngreso($idPrestamo)
    {
        $db = conexion::conectar();

        $stmtBuscar = $db->prepare("SELECT * FROM prestamos WHERE id_prestamo = :id_prestamo AND pasado_a_ingreso = 0");
        $stmtBuscar->bindParam(":id_prestamo", $idPrestamo, PDO::PARAM_INT);
        $stmtBuscar->execute();
        $prestamo = $stmtBuscar->fetch(PDO::FETCH_ASSOC);

        if (!$prestamo) {
            return "YaPasado";
        }

        $fechaHoy = date("Y-m-d");
        $descripcionIngreso = "Devolución préstamo: " . $prestamo["descripcion"];
        $categoriaIngreso   = "Devolución Préstamo";

        $stmtIng = $db->prepare(
            "INSERT INTO ingresos (descripcion, categoria, monto, responsable, fecha)
             VALUES (:descripcion, :categoria, :monto, :responsable, :fecha)"
        );
        $stmtIng->bindParam(":descripcion", $descripcionIngreso, PDO::PARAM_STR);
        $stmtIng->bindParam(":categoria", $categoriaIngreso, PDO::PARAM_STR);
        $stmtIng->bindParam(":monto", $prestamo["monto"], PDO::PARAM_STR);
        $stmtIng->bindParam(":responsable", $prestamo["persona"], PDO::PARAM_STR);
        $stmtIng->bindParam(":fecha", $fechaHoy, PDO::PARAM_STR);

        if (!$stmtIng->execute()) {
            return "Error";
        }

        $stmtUpd = $db->prepare(
            "UPDATE prestamos
             SET estado = 'Pagado',
                 medio_pago = 'Cuenta',
                 fecha_pago = COALESCE(fecha_pago, :fecha_pago),
                 pasado_a_ingreso = 1
             WHERE id_prestamo = :id_prestamo"
        );
        $stmtUpd->bindParam(":fecha_pago", $fechaHoy, PDO::PARAM_STR);
        $stmtUpd->bindParam(":id_prestamo", $idPrestamo, PDO::PARAM_INT);

        return $stmtUpd->execute() ? "OK" : "Error";
    }

    public static function marcarPagadoFisico($idPrestamo)
    {
        $fechaHoy = date("Y-m-d");
        $stmt = conexion::conectar()->prepare(
            "UPDATE prestamos
             SET estado = 'Pagado',
                 medio_pago = 'Fisico',
                 fecha_pago = COALESCE(fecha_pago, :fecha_pago)
             WHERE id_prestamo = :id_prestamo"
        );
        $stmt->bindParam(":fecha_pago", $fechaHoy, PDO::PARAM_STR);
        $stmt->bindParam(":id_prestamo", $idPrestamo, PDO::PARAM_INT);

        return $stmt->execute() ? "OK" : "Error";
    }

    // Pendientes que afectan el balance (origen = 'Cuenta')
    public static function sumarPendientesCuenta()
    {
        $stmt = conexion::conectar()->prepare(
            "SELECT COALESCE(SUM(monto), 0) AS totalPendienteCuenta
             FROM prestamos
             WHERE estado = 'Pendiente' AND origen = 'Cuenta'"
        );
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Pendientes en efectivo/físico (origen = 'Fisico')
    public static function sumarPendientesFisico()
    {
        $stmt = conexion::conectar()->prepare(
            "SELECT COALESCE(SUM(monto), 0) AS totalPendienteFisico
             FROM prestamos
             WHERE estado = 'Pendiente' AND origen = 'Fisico'"
        );
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function sumarPendientes()
    {
        $stmt = conexion::conectar()->prepare(
            "SELECT COALESCE(SUM(monto), 0) AS totalPendiente
             FROM prestamos
             WHERE estado = 'Pendiente'"
        );
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

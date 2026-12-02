<?php

require_once "conexion.php";

class modeloIngreso
{
    public static function sumarIngresos()
    {
        $stmt = conexion::conectar()->prepare("SELECT COALESCE(SUM(monto), 0) AS totalIngresos FROM ingresos");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function traerDatosIngresos($item = null, $valor = null)
    {
        if ($valor != null) {                    // ← evalúa $valor, no $item
            $stmt = conexion::conectar()->prepare("SELECT * FROM ingresos WHERE id_ingreso = :valor");
            $stmt->bindParam(":valor", $valor, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $stmt = conexion::conectar()->prepare("SELECT * FROM ingresos ORDER BY id_ingreso DESC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    public static function guardarIngreso($datos)
    {
        $stmt = conexion::conectar()->prepare("INSERT INTO ingresos (descripcion, categoria, monto, responsable, fecha) VALUES (:descripcion, :categoria, :monto, :responsable, :fecha)");

        $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
        $stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
        $stmt->bindParam(":monto", $datos["monto"], PDO::PARAM_STR);
        $stmt->bindParam(":responsable", $datos["responsable"], PDO::PARAM_STR);
        $stmt->bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);

        if ($stmt->execute()) {
            return "OK";
        } else {
            return "Error";
        }
    }

    public static function editarIngreso($datos)
    {
        $stmt = conexion::conectar()->prepare("UPDATE ingresos SET descripcion=:descripcion, categoria=:categoria, monto=:monto, responsable=:responsable, fecha=:fecha WHERE id_ingreso=:id_ingreso");

        $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
        $stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
        $stmt->bindParam(":monto", $datos["monto"], PDO::PARAM_STR);
        $stmt->bindParam(":responsable", $datos["responsable"], PDO::PARAM_STR);
        $stmt->bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);
        $stmt->bindParam(":id_ingreso", $datos["id_ingreso"], PDO::PARAM_INT);


        if ($stmt->execute()) {
            return "OK";
        } else {
            return "Error";
        }
    }

    public static function eliminarIngreso($id)
    {
        $stm = conexion::conectar()->prepare("DELETE FROM ingresos WHERE id_ingreso=:id");
        $stm->bindParam(":id", $id, PDO::PARAM_INT);
        if ($stm->execute()) {
            return 1;
        } else {
            return 0;
        }
    }
}

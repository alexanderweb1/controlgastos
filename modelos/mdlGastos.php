<?php

require_once "conexion.php";

class modeloGasto
{
    public static function sumarGastos()
    {
        $stmt = conexion::conectar()->prepare("SELECT COALESCE(SUM(monto), 0) AS totalGastos FROM gastos");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function traerDatosGastos($item = null, $valor = null)
    {
        if ($valor != null) {                    // ← evalúa $valor, no $item
            $stmt = conexion::conectar()->prepare("SELECT * FROM gastos WHERE id_gasto = :valor");
            $stmt->bindParam(":valor", $valor, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $stmt = conexion::conectar()->prepare("SELECT * FROM gastos ORDER BY id_gasto DESC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    public static function guardarGasto($datos)
    {
        $stmt = conexion::conectar()->prepare("INSERT INTO gastos (descripcion, categoria, monto, fecha) VALUES (:descripcion, :categoria, :monto, :fecha)");
        $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
        $stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
        $stmt->bindParam(":monto", $datos["monto"], PDO::PARAM_STR);
        $stmt->bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);

        if ($stmt->execute()) {
            return "OK";
        } else {
            return "Error";
        }
    }

    public static function editarGastos($datos)
    {
        $stmt = conexion::conectar()->prepare("UPDATE gastos SET descripcion=:descripcion, categoria=:categoria, monto=:monto, fecha=:fecha WHERE id_gasto=:id_gasto");

        $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
        $stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
        $stmt->bindParam(":monto", $datos["monto"], PDO::PARAM_STR);
        $stmt->bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);
        $stmt->bindParam(":id_gasto", $datos["id_gasto"], PDO::PARAM_INT);


        if ($stmt->execute()) {
            return "OK";
        } else {
            return "Error";
        }
    }

    public static function eliminarGasto($id)
    {
        $stm = conexion::conectar()->prepare("DELETE FROM gastos WHERE id_gasto=:id");
        $stm->bindParam(":id", $id, PDO::PARAM_INT);
        if ($stm->execute()) {
            return 1;
        } else {
            return 0;
        }
    }
}

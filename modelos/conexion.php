<?php

class conexion
{
    public static function conectar()
    {
        $host = "rwpoae.h.filess.io";
        $port = "3305";
        $dbname = "control_gastos_uponhisput";
        $usuario = "control_gastos_uponhisput";
        $password = 'Dev2026*'; // Usa comillas simples para proteger caracteres especiales

        try {
            $con = new PDO(
                "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
                $usuario,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
            return $con;
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}

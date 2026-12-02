<?php
class conexion
{
    public static function conectar()
    {
        $con = new PDO("mysql:host=localhost;dbname=control_gastos;charset=utf8", "desarrollo", "Dev2026*");
        return $con;
    }
}

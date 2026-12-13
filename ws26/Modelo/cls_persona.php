<?php
require_once __DIR__ . '/cls_conexion.php';

class cls_persona
{
    public function loggin($usu, $cla)
    {
        try {
            $conex = new cls_conexion();
            $cn = $conex->conectar();
            $stmt = mysqli_prepare(
                $cn,
                "SELECT * FROM persona WHERE ci_persona = ? AND clave_persona = ?"
            );
            mysqli_stmt_bind_param($stmt, "ss", $usu, $cla);
            mysqli_stmt_execute($stmt);
            return mysqli_stmt_get_result($stmt);
        } catch (mysqli_sql_exception $e) {
            return false;
        }
    }

    public function insert($cedula, $nombre, $apellido, $clave, $correo)
    {
        try {
            $conex = new cls_conexion();
            $cn = $conex->conectar();
            $stmt = mysqli_prepare(
                $cn,
                "INSERT INTO persona (ci_persona, nom_persona, ape_persona, clave_persona, correo_persona) VALUES (?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "sssss", $cedula, $nombre, $apellido, $clave, $correo);
            return mysqli_stmt_execute($stmt);
        } catch (mysqli_sql_exception $e) {
            return false;
        }
    }

    public function actualizar($nombre, $apellido, $correo, $clave, $cod_persona)
    {
        try {
            $conex = new cls_conexion();
            $cn = $conex->conectar();

            $stmt = mysqli_prepare(
                $cn,
                "UPDATE persona
                SET nom_persona = ?, ape_persona = ?, correo_persona = ?, clave_persona = ?
                WHERE cod_persona = ?"
            );
            mysqli_stmt_bind_param(
                $stmt, "ssssi", $nombre, $apellido, $correo, $clave, $cod_persona
            );

            return mysqli_stmt_execute($stmt);
        } catch (mysqli_sql_exception $e) {
            return false;
        }
    }

    public function eliminar($cod_persona)
    {
        try {
            $conex = new cls_conexion();
            $cn = $conex->conectar();

            $stmt = mysqli_prepare($cn, "DELETE FROM persona WHERE cod_persona = ?");
            mysqli_stmt_bind_param($stmt, "i", $cod_persona);

            return mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
        } catch (mysqli_sql_exception $e) {
            return false;
        }
    }

    public function recuperarClave($cedula, $correo, $clave)
    {
        try {
            $conex = new cls_conexion();
            $cn = $conex->conectar();

            $stmt = $cn->prepare(
                'UPDATE persona
                SET clave_persona = ?
                WHERE ci_persona = ? AND correo_persona = ?'
            );

            $stmt->bind_param('sss', $clave, $cedula, $correo);

            return $stmt->execute() && $stmt->affected_rows === 1;
        } catch (mysqli_sql_exception $e) {
            return false;
        }
    }
}
?>
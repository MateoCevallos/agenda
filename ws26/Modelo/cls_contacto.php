<?php

require_once __DIR__ . '/cls_conexion.php';

class cls_contacto
{
    public function listar($cod_persona)
    {
        $conex = new cls_conexion();
        $cn = $conex->conectar();

        $stmt = mysqli_prepare(
            $cn,
            "SELECT cod_contacto, nom_contacto, ape_contacto,
                    telefono_contacto, email_contacto
             FROM contacto
             WHERE persona_cod_persona = ?
             ORDER BY nom_contacto, ape_contacto, cod_contacto"
        );

        mysqli_stmt_bind_param($stmt, "i", $cod_persona);
        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    }

    public function crear($dueno, $nombre, $apellido, $telefono, $correo)
    {
        $conex = new cls_conexion();
        $cn = $conex->conectar();

        $stmt = mysqli_prepare(
            $cn,
            "INSERT INTO contacto (
                nom_contacto, ape_contacto, telefono_contacto,
                email_contacto, persona_cod_persona
            ) VALUES (?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt, "ssssi",
            $nombre, $apellido, $telefono, $correo, $dueno
        );

        return mysqli_stmt_execute($stmt);
    }
    
    public function actualizar($codigo, $dueno, $nombre, $apellido, $telefono, $correo)
    {
        $conex = new cls_conexion();
        $cn = $conex->conectar();

        $stmt = mysqli_prepare(
            $cn,
            "UPDATE contacto
            SET nom_contacto = ?, ape_contacto = ?,
                telefono_contacto = ?, email_contacto = ?
            WHERE cod_contacto = ? AND persona_cod_persona = ?"
        );
        mysqli_stmt_bind_param(
            $stmt, "ssssii",
            $nombre, $apellido, $telefono, $correo, $codigo, $dueno
        );

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }

        if (mysqli_stmt_affected_rows($stmt) === 1) {
            return true;
        }


        $verificar = mysqli_prepare(
            $cn,
            "SELECT cod_contacto FROM contacto
            WHERE cod_contacto = ? AND persona_cod_persona = ?"
        );
        mysqli_stmt_bind_param($verificar, "ii", $codigo, $dueno);
        mysqli_stmt_execute($verificar);

        return mysqli_num_rows(mysqli_stmt_get_result($verificar)) === 1;
    }

    public function eliminar($codigo, $dueno)
    {
        $conex = new cls_conexion();
        $cn = $conex->conectar();

        $stmt = mysqli_prepare(
            $cn,
            "DELETE FROM contacto
            WHERE cod_contacto = ? AND persona_cod_persona = ?"
        );
        mysqli_stmt_bind_param($stmt, "ii", $codigo, $dueno);

        return mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
    }
}
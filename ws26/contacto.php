<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/Modelo/cls_contacto.php';

$post = json_decode(file_get_contents('php://input'), true);
$dueno = $_SESSION['cod_persona'] ?? null;

if ($dueno === null) {
    echo json_encode(['estado' => false, 'mensaje' => 'Debes iniciar sesión']);
    exit;
}

$accion = is_array($post) ? ($post['accion'] ?? '') : '';

try {
    $contacto = new cls_contacto();

    if ($accion === 'listar') {
        $respuesta = [
            'estado' => true,
            'contactos' => $contacto->listar($dueno)
        ];
    } elseif ($accion === 'crear') {
        $nombre = trim($post['nombre'] ?? '');
        $apellido = trim($post['apellido'] ?? '');
        $telefono = trim($post['telefono'] ?? '');
        $correo = trim($post['correo'] ?? '');

        if ($nombre === '' || $apellido === '') {
            $respuesta = [
                'estado' => false,
                'mensaje' => 'Ingresa el nombre y el apellido'
            ];
        } else {
            $ok = $contacto->crear(
                $dueno,
                $nombre,
                $apellido,
                $telefono === '' ? null : $telefono,
                $correo === '' ? null : $correo
            );

            $respuesta = [
                'estado' => $ok,
                'mensaje' => $ok ? 'Contacto creado' : 'No se pudo crear el contacto'
            ];
        }
    } elseif ($accion === 'actualizar' || $accion === 'eliminar') {
        $codigo = filter_var(
            $post['codigo'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($codigo === false) {
            $respuesta = ['estado' => false, 'mensaje' => 'Código de contacto inválido'];
        } elseif ($accion === 'eliminar') {
            $ok = $contacto->eliminar($codigo, $dueno);
            $respuesta = [
                'estado' => $ok,
                'mensaje' => $ok ? 'Contacto eliminado' : 'No se pudo eliminar el contacto'
            ];
        } else {
            $nombre = trim($post['nombre'] ?? '');
            $apellido = trim($post['apellido'] ?? '');
            $telefono = trim($post['telefono'] ?? '');
            $correo = trim($post['correo'] ?? '');

            if ($nombre === '' || $apellido === '') {
                $respuesta = [
                    'estado' => false,
                    'mensaje' => 'Ingresa el nombre y el apellido'
                ];
            } else {
                $ok = $contacto->actualizar(
                    $codigo, $dueno, $nombre, $apellido,
                    $telefono === '' ? null : $telefono,
                    $correo === '' ? null : $correo
                );

                $respuesta = [
                    'estado' => $ok,
                    'mensaje' => $ok ? 'Contacto actualizado' : 'No se pudo actualizar el contacto'
                ];
            }
        }
    } else {
        $respuesta = ['estado' => false, 'mensaje' => 'Acción no reconocida'];
    }
} catch (mysqli_sql_exception | TypeError $e) {
    $respuesta = ['estado' => false, 'mensaje' => 'No se pudo procesar la solicitud'];
}

echo json_encode($respuesta); 
<?php
require_once __DIR__ . '/Modelo/cls_persona.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PUT,GET,POST,DELETE,OPTIONS');
header('Access-Control-Allow-Headers: Origin, Content-Type, Authorization, Accept, X-Requested-With, x-xsrf-token');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$post = json_decode(file_get_contents('php://input'), true);
$respuesta = ['estado' => false, 'mensaje' => 'Solicitud no válida'];

switch ($post['accion'] ?? '') {
    case 'vcedula':
        $respuesta = ['mensaje' => ($post['cedula'] ?? '') === '123456789'
            ? 'Cedula correcta'
            : 'no existe la cedula'];
        break;

    case 'loggin':
        $usuario = is_string($post['usuario'] ?? null) ? trim($post['usuario']) : '';
        $clave = is_string($post['clave'] ?? null) ? $post['clave'] : '';
        $resultado = (new cls_persona())->loggin($usuario, $clave);
        $persona = $resultado ? $resultado->fetch_assoc() : null;
        $respuesta = $persona
            ? ['estado' => true, 'codigo' => $persona['cod_persona']]
            : ['estado' => false, 'mensaje' => 'No se pudo iniciar sesión. Revisa el usuario y la clave.'];
        break;

    case 'crearCuenta':
        $limites = ['cedula' => 12, 'nombre' => 200, 'apellido' => 200, 'correo' => 100, 'clave' => 45];
        $datos = [];
        foreach ($limites as $campo => $limite) {
            $valor = $post[$campo] ?? null;
            if (!is_string($valor) || trim($valor) === '' || mb_strlen(trim($valor)) > $limite) {
                $respuesta['mensaje'] = 'Revisa los campos del formulario';
                break 2;
            }
            $datos[$campo] = $campo === 'clave' ? $valor : trim($valor);
        }

        if (!ctype_digit($datos['cedula']) || !filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
            $respuesta['mensaje'] = 'Revisa la cédula y el correo';
            break;
        }

        $estado = (new cls_persona())->insert(
            $datos['cedula'], $datos['nombre'], $datos['apellido'], $datos['clave'], $datos['correo']
        );
        $respuesta = ['estado' => $estado, 'mensaje' => $estado
            ? 'Cuenta creada correctamente'
            : 'No se pudo crear la cuenta. Verifica si la cédula ya está registrada.'];
        break;
}

echo json_encode($respuesta, JSON_UNESCAPED_UNICODE);
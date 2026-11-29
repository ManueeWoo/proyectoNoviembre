<?php
namespace App\Helpers;

use App\DAO\CandidatosDAO;
use App\DAO\UsuarioDAO;

class Validador
{
    private const TELEFONO = '/^[0-9+ ]{9,15}$/';

    public static function personales(array $v): array
    {
        $errores = [];
        if (trim($v['nombre'] ?? '') === '') {
            $errores['nombre'] = 'El nombre es obligatorio.';
        }
        if (trim($v['ap1'] ?? '') === '') {
            $errores['ap1'] = 'El primer apellido es obligatorio.';
        }
        if (!preg_match(self::TELEFONO, $v['telefono'] ?? '')) {
            $errores['telefono'] = 'El teléfono no es válido.';
        }
        return $errores;
    }

    public static function email(string $email, ?int $ignorarId = null): array
    {
        $errores = [];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores['email'] = 'El email no es válido.';
        } else {
            $usuario = (new UsuarioDAO())->findByEmail($email);
            $loTieneOtro = $usuario !== null && $usuario->getId() !== $ignorarId;

            if ($loTieneOtro || (new CandidatosDAO())->findByEmail($email) !== null) {
                $errores['email'] = 'Ya existe un registro con ese email.';
            }
        }
        return $errores;
    }

    public static function passwords(string $p1, string $p2): array
    {
        $errores = [];
        if ($p1 === '' || $p1 !== $p2) {
            $errores['passwd1'] = 'Las contraseñas no coinciden o están vacías.';
        }
        return $errores;
    }

    public static function archivo(string $campo, ?array $fichero, array $tipos, int $maxMb): array
    {
        $errores = [];
        $subido = $fichero !== null && $fichero['error'] !== UPLOAD_ERR_NO_FILE;

        if ($subido) {
            if ($fichero['error'] !== UPLOAD_ERR_OK) {
                $errores[$campo] = 'Error al subir el archivo.';
            } elseif (!isset($tipos[mime_content_type($fichero['tmp_name'])])) {
                $errores[$campo] = 'Formato de archivo no permitido.';
            } elseif ($fichero['size'] > $maxMb * 1024 * 1024) {
                $errores[$campo] = "El archivo no puede superar $maxMb MB.";
            }
        }
        return $errores;
    }

    public static function enteroMinimo(string $campo, mixed $valor, int $min, string $mensaje): array
    {
        $errores = [];
        $numero = filter_var($valor, FILTER_VALIDATE_INT);

        if ($numero === false || $numero < $min) {
            $errores[$campo] = $mensaje;
        }
        return $errores;
    }


    public static function oferta(array $v): array
    {
        $errores = array_merge(
            self::enteroMinimo('puntos', $v['puntos'] ?? '', 1, 'Los puntos deben ser mayores que 0.'),
            self::enteroMinimo('tiempo', $v['tiempo'] ?? '', 1, 'El tiempo debe ser mayor que 0.')
        );
        if (trim($v['descripcion'] ?? '') === '') {
            $errores['descripcion'] = 'La descripción es obligatoria.';
        }
        return $errores;
    }
}
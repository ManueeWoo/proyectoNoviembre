<?php
namespace App\Controladores;

use App\DAO\CandidatosDAO;
use App\DAO\CategoriaDAO;
use App\DAO\ServicioDAO;
use App\DAO\UsuarioDAO;
use App\DAO\OfertaDAO;
use App\Helpers\Respondedor;
use App\Helpers\Sesion;
use App\Helpers\Validador;
use App\Modelo\Usuario;
use App\Services\ConfigMail;
use App\Services\MailService;
use App\Services\PdfService;
use DateTime;

class ControladorAPIUsuario {

    public function darCategorias() {
        $categorias = (new CategoriaDAO())->findAll();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($categorias);
    }

    public function darServicios(int $id) {
        $servicios = (new ServicioDAO())->findByIdCat($id);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($servicios);
    }

    public function darAllServicios() {
        $servicios = (new ServicioDAO())->findAll();
        $ofertaDAO = new OfertaDAO();
        $datos = [];

        foreach ($servicios as $servicio) {
            $categoria = $servicio->getCat();

            $datos[] = [
                'id'          => $servicio->getId(),
                'titulo'      => $servicio->getTitulo(),
                'descripcion' => $servicio->getDescripcion(),
                'categoria'   => [
                    'id'     => $categoria->getId(),
                    'titulo' => $categoria->getTitulo(),
                ],
                'numOfertas'  => $ofertaDAO->findByCountServicio($servicio->getId()),
            ];
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos);
    }

    
public function registrar() {
    $statusCode = 200;
    $errores = [];
    $candidato = null;

        if (Sesion::dameLaSesion("user") !== null) {
            $errores['existe'] = 'Ya estas registrado';
        } else {
            $nombre    = trim($_POST['nombre'] ?? '');
            $ape1      = trim($_POST['ape1'] ?? '');
            $ape2      = trim($_POST['ape2'] ?? '');
            $email     = trim($_POST['email'] ?? '');
            $telefono  = trim($_POST['telefono'] ?? '');

            $passwd1   = $_POST['passwd1'] ?? '';
            $passwd2   = $_POST['passwd2'] ?? '';

            $servicios = (array)($_POST['servicios'] ?? []);

            $pdfSubido = isset($_FILES['pdf'])
                && $_FILES['pdf']['error'] !== UPLOAD_ERR_NO_FILE;

            $errores = array_merge(
                Validador::personales([
                    'nombre' => $nombre,
                    'ap1' => $ape1,
                    'telefono' => $telefono
                ]),
                Validador::email($email),
                Validador::passwords($passwd1, $passwd2),
                Validador::archivo(
                    'pdf',
                    $_FILES['pdf'] ?? null,
                    ['application/pdf' => 'pdf'],
                    2
                )
            );

            if (empty($errores)) {
                $idsServicios = [];

                foreach ($servicios as $idServicio) {
                    $idS = (int)$idServicio;

                    if ((new ServicioDAO())->findById($idS) !== null) {
                        $idsServicios[$idS] = $idS;
                    }
                }

                $nombrePdf = $pdfSubido
                    ? "pdf_" . $email . ".pdf"
                    : null;

                $candidato = new Usuario(
                    $nombre,
                    $ape1,
                    $ape2,
                    (new DateTime())->format('Y-m-d'),
                    $telefono,
                    150,
                    "usuario",
                    $email,
                    $passwd1,
                    $nombrePdf
                );

                $dao = new CandidatosDAO();

                $idCandidato = $dao->registrar(
                    $candidato,
                    array_values($idsServicios)
                );

                if ($idCandidato === false) {
                    $errores['general'] = 'No se pudo completar el registro.';

                } elseif ($pdfSubido) {
                    $carpeta = __DIR__ . '/../Public/upload/pdf/';

                    if (!move_uploaded_file(
                        $_FILES['pdf']['tmp_name'],
                        $carpeta . $nombrePdf
                    )) {
                        $dao->eliminarUserId($idCandidato);
                        $errores['pdf'] = 'No se pudo guardar el PDF.';
                    }
                }
            }
        }

        if (empty($errores) && $candidato !== null) {
            $mailService = new MailService(
                new PdfService(),
                (new ConfigMail())->getConfig()
            );

            $mailService->sendPendingRegistrationEmail($candidato);
        }

    if (!empty($errores)) {
        $statusCode = 400;
    }

    Respondedor::jsonResponse([
        'ok' => empty($errores),
        'errores' => $errores
    ], $statusCode);
}

}
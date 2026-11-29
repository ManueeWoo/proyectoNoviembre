<?php
namespace App\Controladores;

use App\DAO\OfertaDAO;
use App\DAO\ServicioDAO;
use App\Helpers\Sesion;
use App\Helpers\Validador;
use App\Modelo\Oferta;
use App\Modelo\Usuario;
use Twig\Environment;
class ControladorOfertas{
    private Environment $twig;
    public function __construct(Environment $twig){
        $this->twig= $twig;
    }

public function sacarOfertasByServicio(int $id) {

    $servicioDAO = new ServicioDAO();
    $ofertaDAO = new OfertaDAO();
    $servicio = $servicioDAO->findById($id);

    if ($servicio === null) {
        header("Location: /servicios");
        exit;
    }

    $ofertas = $ofertaDAO->findByIdServicio($id);

    echo $this->twig->render("contenidos/oferta.html.twig", [
        "servicio" => $servicio,
        "ofertas" => $ofertas
    ]);
}

public function verOferta(int $id) {
    $oferta = (new OfertaDAO())->findById($id);
    if ($oferta === null) {
        header("Location: /servicios");
        exit;
    }

    echo $this->twig->render("contenidos/verOferta.html.twig", [
        "oferta" => $oferta
    ]);
}

private function ofertaPropia(int $id): Oferta {
    $u = Sesion::dameLaSesion("user");
    if ($u === null) {
        header("Location: /login");
    }else{
        $o = (new OfertaDAO())->findById($id);
        if ($o === null || $o->getUsuario()->getId() !== $u->getId()) {
            $o = null;
        }
    }
    return $o;
}

private function pintarMisOfertas(Usuario $u, array $valores, array $errores): void {
    echo $this->twig->render("contenidos/misOfertas.html.twig", [
        "servicios" => (new ServicioDAO())->findServiciosUser($u->getId()),
        "ofertas"   => (new OfertaDAO())->findByIdUsuario($u->getId()),
        "valores"   => $valores,
        "errores"   => $errores,
    ]);
}

public function misOfertas() {
    $u = Sesion::dameLaSesion("user");
    if ($u === null) {
        header("Location: /login");
    }else{
        $this->pintarMisOfertas($u, [], []);
    }
}

public function crearOferta() {
     $u = Sesion::dameLaSesion("user");
    if ($u === null) {
        header("Location: /login");
    }else{
        
    $valores = [
        "servicio"    => (int)($_POST['servicio'] ?? 0),
        "puntos"      => (int)($_POST['puntos'] ?? 0),
        "tiempo"      => (int)($_POST['tiempo'] ?? 0),
        "descripcion" => trim($_POST['descripcion'] ?? ''),
        "activo"      => isset($_POST['activo']) ? 1 : 0,
    ];

    $errores = Validador::oferta($valores);
    $servicio = (new ServicioDAO())->findById($valores["servicio"]);
    if ($servicio === null) {
        $errores['servicio'] = 'Elige un servicio válido.';
    }

    if (empty($errores)) {
        $o = new Oferta($servicio, $u, $valores["puntos"], $valores["descripcion"], $valores["tiempo"], $valores["activo"]);
        if ((new OfertaDAO())->insertarOferta($o)) {
            header("Location: /ofertas");
            exit;
        }
        $errores['general'] = 'No se pudo guardar la oferta.';
    }
    $this->pintarMisOfertas($u, $valores, $errores);
    }
}

public function borrarOferta(int $id) {
    $o = $this->ofertaPropia($id); 
    if($o !== null){
    (new OfertaDAO())->eliminarOfertaId($id);
        header("Location: /ofertas");
    }  
}

public function cambiarEstado(int $id) {
    $o = $this->ofertaPropia($id);
    if($o !== null){
        (new OfertaDAO())->cambiarEstado($id, !$o->getActivo()); 
        header("Location: /ofertas");
    }
    
}


private function pintarEdicion(Oferta $oferta, array $valores, array $errores): void {
    echo $this->twig->render("contenidos/editarOferta.html.twig", [
        "oferta"  => $oferta,
        "valores" => $valores,
        "errores" => $errores,
    ]);
}

public function formEditar(int $id) {
    $oferta = $this->ofertaPropia($id);
        if($oferta !== null){
            $valores = [
            "puntos"      => $oferta->getPuntos(),
            "tiempo"      => $oferta->getTiempoEstimado(),
            "descripcion" => $oferta->getDescripcion(),
            "activo"      => $oferta->getActivo(),
        ];
        $this->pintarEdicion($oferta, $valores, []);
    }
}

public function actualizarOferta(int $id) {
     $u = Sesion::dameLaSesion("user");
    $oferta = $this->ofertaPropia($id);   

    $valores = [
        "puntos"      => (int)($_POST['puntos'] ?? 0),
        "tiempo"      => (int)($_POST['tiempo'] ?? 0),
        "descripcion" => trim($_POST['descripcion'] ?? ''),
        "activo"      => isset($_POST['activo']),
    ];

    $errores = Validador::oferta($valores);

    if (empty($errores)) {
        
        if ((new OfertaDAO())->actualizarOfertaEdicion(
            $id, $valores["puntos"], $valores["descripcion"], $valores["tiempo"],
            $valores["activo"], $u->getId())) {
            header("Location: /ofertas");
            exit;
        }
        $errores['general'] = 'No se pudo guardar la oferta.';
    }

    $this->pintarEdicion($oferta, $valores, $errores);
}
}
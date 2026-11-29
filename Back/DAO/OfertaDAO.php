<?php
namespace App\DAO;
use App\DAO\ConexionDB;
use App\Modelo\Oferta;
use App\Modelo\Usuario;
use PDO;

class OfertaDAO{
    private PDO $pdo;

    public function __construct(){
        $this->pdo = ConexionDB::getConnection();
    }

    //CRUD
    public function insertarOferta(Oferta $o): bool{
        $sentencia = "INSERT INTO oferta (id_servicio, id_user, puntos, descripcion, tiempo_estimado, activo) VALUES (:id_servicio, :id_user, :puntos, :descripcion, :tiempo_estimado, :activo)";
        $pStatment = $this->pdo->prepare($sentencia);
        $esCorrecto = $pStatment->execute([
            ":id_servicio" => $o->getServicio()->getId(),
            ":id_user" => $o->getUsuario()->getId(),
            ":puntos" => $o->getPuntos(),
            ":descripcion" => $o->getDescripcion(),
            ":tiempo_estimado" => $o->getTiempoEstimado(),
            ":activo" => $o->getActivo()
        ]);
        if($esCorrecto){
            $o->setId($this->pdo->lastInsertId());
        }
        return $esCorrecto;
    }

    public function actualizarOferta(Oferta $o, int $id): bool{
        $sentencia = "UPDATE oferta SET id_servicio = :id_servicio, id_user = :id_user, puntos = :puntos, descripcion = :descripcion, tiempo_estimado = :tiempo_estimado, activo = :activo WHERE id = :id";
        $pStatment = $this->pdo->prepare($sentencia);
        return $pStatment->execute([
            ":id_servicio" => $o->getServicio()->getId(),
            ":id_user" => $o->getUsuario()->getId(),
            ":puntos" => $o->getPuntos(),
            ":descripcion" => $o->getDescripcion(),
            ":tiempo_estimado" => $o->getTiempoEstimado(),
            ":activo" => $o->getActivo(),
            ":id" => $id
        ]);
    }

    public function eliminarOferta(Oferta $o): bool{
        $sentencia = "DELETE FROM oferta WHERE id = :id";
        $pStatment = $this->pdo->prepare($sentencia);
        return $pStatment->execute([":id" => $o->getId()]);
    }

    public function eliminarOfertaId(int $id): bool{
        $sentencia = "DELETE FROM oferta WHERE id = :id";
        $pStatment = $this->pdo->prepare($sentencia);
        return $pStatment->execute([":id" => $id]);
    }

    public function cambiarEstado(int $id, bool $activo):bool{
        $sentencia = "UPDATE oferta SET activo = :activo WHERE id = :id";
        $pStatment = $this->pdo->prepare($sentencia);
        return $pStatment->execute([":activo" => (int)$activo, ":id"=> $id]);
    }

    public function actualizarOfertaEdicion(int $id, int $puntos, string $descripcion, int $tiempo, bool $activo, int $idUser): bool {
    $stmt = $this->pdo->prepare(
        "UPDATE oferta
            SET puntos = :puntos, descripcion = :descripcion, tiempo_estimado = :tiempo, activo = :activo
          WHERE id = :id AND id_user = :user"
    );
    return $stmt->execute([
        ":puntos" => $puntos, ":descripcion" => $descripcion, ":tiempo" => $tiempo,
        ":activo" => (int)$activo, ":id" => $id, ":user" => $idUser,
    ]);
}

    //QUERY

    public function findAll(): array{
        $resultado = $this->pdo->query("SELECT id_servicio, id_user, puntos, descripcion, tiempo_estimado, activo, id FROM oferta");
        $ofertas = [];
        foreach($resultado->fetchAll() as $fila){
            $ofertas[] = $this->filaToOferta($fila);
        }
        return $ofertas;
    }

    public function findById(int $id): ?Oferta{
        $resultado = $this->pdo->prepare("SELECT id_servicio, id_user, puntos, descripcion, tiempo_estimado, activo, id FROM oferta WHERE id = :id");
        $resultado->execute([":id" => $id]);
        $valores = $resultado->fetch(PDO::FETCH_ASSOC);
        if($valores === false){
            return null;
        }
        return $this->filaToOferta($valores);
    }

    public function findByUser(int $id): ?Usuario{
        $resultado = $this->pdo->prepare("SELECT u.* from oferta as o join usuario as u on o.id_user = u.id where o.id_user=:id");
        $resultado->execute([":id" => $id]);
        $valores = $resultado->fetch(PDO::FETCH_ASSOC);
        if($valores === false){
            return null;
        }
        return new Usuario(
            nombre: $valores['nombre'],
            ap1: $valores['ap1'],
            ap2: $valores['ap2'],
            alta: $valores['alta'],
            telefono: $valores['tel'],
            saldo: $valores['saldo'],
            rol: $valores['rol'],
            email: $valores['email'],
            contrasenia: $valores['contrasenia'],
            pdf: $valores['pdf'] ?? null,
            foto: $valores['foto'] ?? null,
            id: (int)$valores['id']
        );
    }

    public function findByCountServicio(int $id): int{
        $resultado = $this->pdo->prepare("SELECT count(*) from oferta where id_servicio = :id");
        $resultado->execute([":id" => $id]);
        return $resultado->fetchColumn();
    }


    public function findByIdServicio(int $id): array{
        $resultado = $this->pdo->prepare("SELECT id_servicio, id_user, puntos, descripcion, tiempo_estimado, activo, id FROM oferta WHERE id_servicio = :id");
        $ofertas = [];
        $resultado->execute([":id"=>$id]);
        foreach($resultado->fetchAll() as $fila){
            $ofertas[] = $this->filaToOferta($fila);
        }
        return $ofertas;
    }

    public function findByIdUsuario(int $id): array{
        $resultado = $this->pdo->prepare("SELECT id_servicio, id_user, puntos, descripcion, tiempo_estimado, activo, id FROM oferta WHERE id_user = :id");
        $ofertas = [];
        $resultado->execute([":id"=>$id]);
        foreach($resultado->fetchAll() as $fila){
            $ofertas[] = $this->filaToOferta($fila);
        }
        return $ofertas;
    }

    public function filaToOferta(array $datos): Oferta{
        $servicio = ((new ServicioDAO())->findById($datos['id_servicio']));
        $user = ((new UsuarioDAO())->findById($datos['id_user']));
        return new Oferta($servicio, $user, $datos['puntos'], $datos['descripcion'], $datos['tiempo_estimado'], $datos['activo'], $datos['id']);
    }
}
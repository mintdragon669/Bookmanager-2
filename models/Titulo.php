<?php
class Titulo
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.precio, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p ON p.id_pub = t.id_pub
                ORDER BY t.titulo, t.id_titulo";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM titulos WHERE id_titulo = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare(
            "SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $datos): bool
    {
        $sql = "INSERT INTO titulos
                    (id_titulo, titulo, tipo, id_pub, precio, notas, fecha_pub, contrato)
                VALUES
                    (:id, :titulo, :tipo, :id_pub, :precio, :notas, :fecha_pub, :contrato)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'        => $datos['id_titulo'],
            ':titulo'    => $datos['titulo'],
            ':tipo'      => $datos['tipo'],
            ':id_pub'    => $datos['id_pub'],
            ':precio'    => $datos['precio'],
            ':notas'     => $datos['notas'],
            ':fecha_pub' => $datos['fecha_pub'],
            ':contrato'  => $datos['contrato'],
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $sql = "UPDATE titulos
                SET titulo = :titulo, tipo = :tipo, id_pub = :id_pub,
                    precio = :precio, notas = :notas, contrato = :contrato
                WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo'   => $datos['titulo'],
            ':tipo'     => $datos['tipo'],
            ':id_pub'   => $datos['id_pub'],
            ':precio'   => $datos['precio'],
            ':notas'    => $datos['notas'],
            ':contrato' => $datos['contrato'],
            ':id'       => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM titulos WHERE id_titulo = :id");
        return $stmt->execute([':id' => $id]);
    }
}
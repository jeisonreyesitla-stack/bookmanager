<?php

class Titulo
{
    private $db;
    private $tabla = "titulos";

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAll()
    {
        $sql = "SELECT t.*, p.nombre_pub FROM " . $this->tabla . " t
                JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.id_titulo";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM " . $this->tabla . " WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($datos)
    {
        $sql = "INSERT INTO " . $this->tabla . " (titulo, id_pub, precio) VALUES (:titulo, :id_pub, :precio)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":titulo", $datos['titulo']);
        $stmt->bindParam(":id_pub", $datos['id_pub']);
        $stmt->bindParam(":precio", $datos['precio']);
        return $stmt->execute();
    }

    public function update($id, $datos)
    {
        $sql = "UPDATE " . $this->tabla . " SET titulo = :titulo, id_pub = :id_pub, precio = :precio WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":titulo", $datos['titulo']);
        $stmt->bindParam(":id_pub", $datos['id_pub']);
        $stmt->bindParam(":precio", $datos['precio']);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $sql = "DELETE FROM " . $this->tabla . " WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function getPublicadores()
    {
        $sql = "SELECT * FROM publicadores ORDER BY nombre_pub";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

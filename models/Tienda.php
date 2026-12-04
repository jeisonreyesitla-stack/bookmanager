<?php

class Tienda
{
    private $db;
    private $tabla = "tiendas";

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM " . $this->tabla . " ORDER BY id_tienda";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM " . $this->tabla . " WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($datos)
    {
        $sql = "INSERT INTO " . $this->tabla . " (nombre_tienda, ciudad) VALUES (:nombre_tienda, :ciudad)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":nombre_tienda", $datos['nombre_tienda']);
        $stmt->bindParam(":ciudad", $datos['ciudad']);
        return $stmt->execute();
    }

    public function update($id, $datos)
    {
        $sql = "UPDATE " . $this->tabla . " SET nombre_tienda = :nombre_tienda, ciudad = :ciudad WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":nombre_tienda", $datos['nombre_tienda']);
        $stmt->bindParam(":ciudad", $datos['ciudad']);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $sql = "DELETE FROM " . $this->tabla . " WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}

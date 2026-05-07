<?php
class ProduitModel{
    private PDO $pdo;


    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function findAll(): array {
        $sql = "SELECT * FROM produit";
        $stmt= $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function findByID(int $id) : array {
        $sql = "SELECT * FROM produit WHERE id = :id ";
        $stmt= $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function update(produit $produit) : array{
        $sql = "UPDATE produit SET nom = ?, prix = ?, produit = ? ";
        $stmt= $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }




    public function add(produit $produit) : array {
        $sql = "INSERT INTO produit (nom, prix) VALUES (?,?) ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function delete(int $id) : bool {
        $sql = "DELETE FROM produit WHERE id = ? ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }




}


?>
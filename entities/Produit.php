<?php
class Produit {
    private int $id;
    private string $nom;
    private float $prix;

    function __construct(int $id, string $nom, float $prix){
        $this->id = $id;
        $this->nom = $nom;
        $this->prix = $prix;
    }


    public function getId(){
        return $this->id;
    }

    public function getNom(){
        return $this->nom;
    }
    
    public function getPrix(){
        return $this->prix;
    }

    public function setId(int $id){
        $this->id = $id;
    }

    public function setNom(string $nom){
        $this->nom = $nom ;
    }
    
    public function setPrix(float $prix){
        $this->prix = $prix;
    }








}

?>
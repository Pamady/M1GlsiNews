<?php

class Categorie
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM Categorie";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
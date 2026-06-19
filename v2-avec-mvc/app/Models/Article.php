<?php

class Article
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $sql = "
        SELECT Article.*, Categorie.libelle
        FROM Article
        INNER JOIN Categorie
        ON Article.categorie = Categorie.id
        ";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCategorie($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT Article.*, Categorie.libelle
            FROM Article
            INNER JOIN Categorie ON Article.categorie = Categorie.id
            WHERE Categorie.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
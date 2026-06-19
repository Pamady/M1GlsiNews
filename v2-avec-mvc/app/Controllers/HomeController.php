<?php

class HomeController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function index()
    {
        $articleModel  = new Article($this->pdo);
        $categorieModel = new Categorie($this->pdo);

        $articles   = $articleModel->getAll();
        $categories = $categorieModel->getAll();

        require "../app/Views/home.php";
    }

    public function categorie($id)
    {
        $articleModel   = new Article($this->pdo);
        $categorieModel = new Categorie($this->pdo);

        $categories = $categorieModel->getAll();
        $articles   = $articleModel->getByCategorie($id);  // filtre par catégorie

        require "../app/Views/categorie.php";
    }
    
}
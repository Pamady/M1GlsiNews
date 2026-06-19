<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require "../config/database.php";
require "../app/Models/Article.php";
require "../app/Models/Categorie.php";
require "../app/Controllers/HomeController.php";

$controller = new HomeController($pdo);

$page = $_GET['page'] ?? 'home';

if ($page === 'categorie' && isset($_GET['id'])) {
    $controller->categorie($_GET['id']);
} else {
    $controller->index();
}
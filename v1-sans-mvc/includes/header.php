<?php
require_once "connexion.php";

$categories = $pdo->query("SELECT * FROM Categorie")
                  ->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MGLSI News</title>

    <link rel="stylesheet" href="/GlsiNews/v1-sans-mvc/css/style.css">
</head>

<body>

<nav class="navbar">
    <a href="index.php" class="logo">📰 News</a>

    <?php foreach($categories as $categorie): ?>
        <a href="categorie.php?id=<?= $categorie['id'] ?>">
            <?= $categorie['libelle'] ?>
        </a>
    <?php endforeach; ?>
</nav>
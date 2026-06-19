<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Site MVC News</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">📰 News</a>

    <?php foreach($categories as $categorie): ?>
        <a href="index.php?page=categorie&id=<?= $categorie['id'] ?>">
            <?= $categorie['libelle'] ?>
        </a>
    <?php endforeach; ?>
</nav>
<?php
require_once "includes/connexion.php";

$sql = "
SELECT Article.*, Categorie.libelle
FROM Article
INNER JOIN Categorie
ON Article.categorie = Categorie.id
";

$articles = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

include "includes/header.php";
?>

<div class="container">

<h1>SITE D'ACTUALITÉ DU MGLSI</h1>

<?php foreach($articles as $article): ?>

    <div class="article">

        <h2><?= $article['titre'] ?></h2>

        <div class="meta">
            Catégorie : <?= $article['libelle'] ?>
        </div>

        <p><?= $article['contenu'] ?></p>

    </div>

<?php endforeach; ?>

</div>

</body>
</html>
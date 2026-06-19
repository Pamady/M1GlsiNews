<?php
require_once "includes/connexion.php";

$idCategorie = $_GET['id'];

$sql = "
SELECT Article.*, Categorie.libelle
FROM Article
INNER JOIN Categorie
ON Article.categorie = Categorie.id
WHERE Categorie.id = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$idCategorie]);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "includes/header.php";
?>

<div class="container">

<?php if(count($articles) > 0): ?>

    <h1><?= $articles[0]['libelle'] ?></h1>

    <?php foreach($articles as $article): ?>

        <div class="article">
            <h2><?= $article['titre'] ?></h2>
            <p><?= $article['contenu'] ?></p>
        </div>

    <?php endforeach; ?>

<?php else: ?>

    <div class="empty">
        🚫 Aucun article disponible dans cette catégorie
    </div>

<?php endif; ?>

</div>

</body>
</html>
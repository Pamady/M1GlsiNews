<h1>Site d'actualité</h1>

<?php foreach($articles as $article): ?>

    <h2><?= $article['titre'] ?></h2>
    <p><?= $article['libelle'] ?></p>
    <p><?= $article['contenu'] ?></p>
<link rel="stylesheet" href="css/style.css">
    <hr>

<?php endforeach; ?>
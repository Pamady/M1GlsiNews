<?php

$pdo = new PDO(
    "mysql:host=localhost;dbname=mglsi_news;charset=utf8",
    "root",
    ""
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
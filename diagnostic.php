<?php

require_once __DIR__ . "/lib/database.php";

$id = $_GET["id"];
$pdo = obtenirConnexion();
$requete = $pdo->query(
    "SELECT id, titre FROM incident WHERE id = " . $id
);
$incident = $requete->fetchAll();

echo $incident["titre"];

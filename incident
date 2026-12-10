<?php
declare(strict_types=1);
function obtenirTousLesIncidents(PDO $pdo): array
{
    $sql = "
        SELECT id, titre, priorite, clos, cree_le
        FROM incident
        ORDER BY priorite ASC, id ASC
    ";
    $requete = $pdo->query($sql);
}
    return $requete->fetchAll();
<?php

function liste_categories(): array
{
    $db = Flight::db();

    $requete = $db->query('SELECT id, nom FROM categorie ORDER BY id');

    return $requete->fetchAll();
}
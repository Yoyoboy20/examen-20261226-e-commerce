<?php

function page($vue, $donnees = [])
{
    $cats = $donnees['categories'] ?? [];

    Flight::render('partials/header', ['categories' => $cats], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Accueil']);
}
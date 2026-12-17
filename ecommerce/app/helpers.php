<?php

function page($vue, $donnees = [])
{
    $categories = liste_categories();

    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', ['categories' => $categories], 'footer');
    Flight::render(
        $vue,
        array_merge($donnees, ['categories' => $categories]),
        'contenu'
    );
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Accueil']);
}
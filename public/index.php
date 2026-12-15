<?php
// public/index.php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
// Flight::route('/', function () {
// Flight::render('home', ['titre' => 'Accueil']);
// });

function page($view, $donnees)
{
    // Récupérer toutes les catégories depuis la base
    $categories = liste_categories();

    // Le header reçoit toujours les catégories
    Flight::render('partials/header', ['categories' => $categories], 'header');

    Flight::render('partials/footer', [], 'footer');
    Flight::render($view, $donnees, 'contenu');

    Flight::render('layout', ['titre' => 'Accueil']);
}
Flight::route('/', function () {
    page('home', []);
});


Flight::start();

<?php
require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::route('GET /', function () {
    Flight::render('accueil', [], 'contenu');
    Flight::render('layout', ['titre' => 'Accueil']);
});

Flight::map('notFound', function () {
    Flight::response()->status(404);
    Flight::render('404', [], 'contenu');
    Flight::render('layout', ['titre' => 'Page introuvable']);
});

Flight::start();

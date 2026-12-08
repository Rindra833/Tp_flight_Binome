<?php
require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

$config = require __DIR__ . '/../app/config/config.php';
Flight::register('db', PDO::class, ['sqlite:' . $config['db_path']], function (PDO $db) {
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
});

Flight::route('GET /test-base', function () {
    $total = Flight::db()->query('SELECT COUNT(*) FROM clients')->fetchColumn();
    echo 'Clients en base : ' . (int) $total;
});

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

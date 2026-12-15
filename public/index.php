<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';

session_start();
Flight::set('flight.views.path', __DIR__ . '/../app/views');

$config = require __DIR__ . '/../app/config/config.php';
Flight::register('db', PDO::class, ['sqlite:' . $config['db_path']], function (PDO $db) {
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
});

// Expiration de la session après 30 minutes d'inactivité
if (isset($_SESSION['vu']) && time() - $_SESSION['vu'] > 1800) {
    $_SESSION = [];
}
$_SESSION['vu'] = time();

// Protection CSRF de tous les formulaires
Flight::before('start', function () {
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && !hash_equals(csrf(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Formulaire expiré. Revenez en arrière et rechargez la page.');
    }
});

foreach (['auth', 'clients', 'livres', 'emprunts', 'compte'] as $fichier) {
    require __DIR__ . "/../app/controllers/$fichier.php";
}

require __DIR__ . '/../app/models/LivreModel.php';
require __DIR__ . '/../app/api/Reponse.php';
require __DIR__ . '/../app/api/v1/LivrePresenterV1.php';
require __DIR__ . '/../app/api/v1/LivreControllerV1.php';
require __DIR__ . '/../app/api/v2/LivrePresenterV2.php';
require __DIR__ . '/../app/api/v2/LivreControllerV2.php';
require __DIR__ . '/../app/api/routes.php';

Flight::map('notFound', function () {
    if (str_starts_with(Flight::request()->url, '/api')) {
        Reponse::erreur('Route API introuvable', 404);
        return;
    }
    http_response_code(404);
    vue('404', 'Page introuvable');
    exit;
});
Flight::map('error', function (Throwable $e) {
    error_log((string) $e);
    if (str_starts_with(Flight::request()->url, '/api')) {
        Reponse::erreur('Erreur interne', 500);
        return;
    }
    http_response_code(500);
    echo 'Une erreur est survenue. <a href="/">Retour à l\'accueil</a>';
});

Flight::start();

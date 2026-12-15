<?php

Flight::group('/api/v1', function () {
    Flight::route('GET /livres', [LivreControllerV1::class, 'lister']);
    Flight::route('GET /livres/@id:[0-9]+', [LivreControllerV1::class, 'lire']);
});

Flight::group('/api/v2', function () {
    Flight::route('GET /livres', [LivreControllerV2::class, 'lister']);
    Flight::route('GET /livres/@id:[0-9]+', [LivreControllerV2::class, 'lire']);
});

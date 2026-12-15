<?php

Flight::route('GET /api/csrf', function () {
    Reponse::ok(['jeton' => csrf()]);
});

Flight::group('/api/v1', function () {
    Flight::route('GET /livres', [LivreControllerV1::class, 'lister']);
    Flight::route('GET /livres/@id:[0-9]+', [LivreControllerV1::class, 'lire']);
    Flight::route('POST /livres', [LivreControllerV1::class, 'creer']);
    Flight::route('PUT /livres/@id:[0-9]+', [LivreControllerV1::class, 'modifier']);
    Flight::route('DELETE /livres/@id:[0-9]+', [LivreControllerV1::class, 'supprimer']);
}, [new DeprecationMiddleware()]);

Flight::group('/api/v2', function () {
    Flight::route('GET /livres', [LivreControllerV2::class, 'lister']);
    Flight::route('GET /livres/@id:[0-9]+', [LivreControllerV2::class, 'lire']);
    Flight::route('POST /livres', [LivreControllerV2::class, 'creer']);
    Flight::route('PUT /livres/@id:[0-9]+', [LivreControllerV2::class, 'modifier']);
    Flight::route('DELETE /livres/@id:[0-9]+', [LivreControllerV2::class, 'supprimer']);
});

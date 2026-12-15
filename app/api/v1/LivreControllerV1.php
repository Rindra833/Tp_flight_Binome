<?php

class LivreControllerV1
{
    public static function lister(): void
    {
        Reponse::ok(array_map([LivrePresenterV1::class, 'presenter'], LivreModel::lister()));
    }

    public static function lire(int $id): void
    {
        $livre = LivreModel::trouver($id);
        if ($livre === null) {
            Reponse::erreur('Livre introuvable', 404);
            return;
        }
        Reponse::ok(LivrePresenterV1::presenter($livre));
    }
}

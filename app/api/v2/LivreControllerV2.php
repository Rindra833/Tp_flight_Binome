<?php

class LivreControllerV2
{
    public static function lister(): void
    {
        $query = Flight::request()->query;
        $page = filter_var($query['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $limite = filter_var($query['limite'] ?? 10, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
        $categorie = $query['categorie'] ?? null;
        $categorieId = $categorie === null ? null : filter_var($categorie, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($page === false || $limite === false || ($categorie !== null && $categorieId === false)) {
            Reponse::erreur('Paramètres de pagination ou de catégorie invalides', 400);
            return;
        }

        $total = LivreModel::compter($categorieId);
        $livres = LivreModel::lister($categorieId, $limite, ($page - 1) * $limite);
        Reponse::ok([
            'data' => array_map([LivrePresenterV2::class, 'presenter'], $livres),
            'meta' => ['page' => $page, 'limite' => $limite, 'total' => $total],
        ]);
    }

    public static function lire(int $id): void
    {
        $livre = LivreModel::trouver($id);
        if ($livre === null) {
            Reponse::erreur('Livre introuvable', 404);
            return;
        }
        Reponse::ok(LivrePresenterV2::presenter($livre));
    }
}

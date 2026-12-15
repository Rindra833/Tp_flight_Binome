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
            Reponse::erreurV2('PARAMETRES_INVALIDES', 'Paramètres de pagination ou de catégorie invalides', 400);
            return;
        }

        $total = LivreModel::compter($categorieId);
        $livres = LivreModel::lister($categorieId, $limite, ($page - 1) * $limite);
        Reponse::ok([
            'data' => array_map([LivrePresenterV2::class, 'presenter'], $livres),
            'meta' => ['page' => $page, 'limite' => $limite, 'total' => $total],
        ]);
    }

    public static function lire($id): void
    {
        $id = (int) $id;
        $livre = LivreModel::trouver($id);
        if ($livre === null) {
            Reponse::erreurV2('INTROUVABLE', 'Livre introuvable', 404);
            return;
        }
        Reponse::ok(LivrePresenterV2::presenter($livre));
    }

    public static function creer(): void
    {
        if (!Reponse::autoriserGestion(true)) return;
        $donnees = Reponse::corpsJson();
        if ($donnees === null) {
            Reponse::erreurV2('CORPS_INVALIDE', 'Corps JSON invalide', 400);
            return;
        }
        $erreurs = LivreModel::valider($donnees);
        if ($erreurs) {
            Reponse::erreurV2('VALIDATION', 'Les données du livre sont invalides', 400, $erreurs);
            return;
        }
        $id = LivreModel::creer($donnees);
        journal('Livre ajouté via API v2', 'livre', $id);
        Flight::response()->header('Location', "/api/v2/livres/$id");
        Reponse::ok(LivrePresenterV2::presenter(LivreModel::trouver($id)), 201);
    }

    public static function modifier($id): void
    {
        $id = (int) $id;
        if (!Reponse::autoriserGestion(true)) return;
        if (LivreModel::trouver($id) === null) {
            Reponse::erreurV2('INTROUVABLE', 'Livre introuvable', 404);
            return;
        }
        $donnees = Reponse::corpsJson();
        if ($donnees === null) {
            Reponse::erreurV2('CORPS_INVALIDE', 'Corps JSON invalide', 400);
            return;
        }
        $erreurs = LivreModel::valider($donnees);
        if ($erreurs) {
            Reponse::erreurV2('VALIDATION', 'Les données du livre sont invalides', 400, $erreurs);
            return;
        }
        LivreModel::modifier($id, $donnees);
        journal('Livre modifié via API v2', 'livre', $id);
        Reponse::ok(LivrePresenterV2::presenter(LivreModel::trouver($id)));
    }

    public static function supprimer($id): void
    {
        $id = (int) $id;
        if (!Reponse::autoriserGestion(true)) return;
        if (!LivreModel::supprimer($id)) {
            Reponse::erreurV2('INTROUVABLE', 'Livre introuvable', 404);
            return;
        }
        journal('Livre placé dans la corbeille via API v2', 'livre', $id);
        Reponse::aucuneContenu();
    }
}

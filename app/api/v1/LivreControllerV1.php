<?php

class LivreControllerV1
{
    public static function lister(): void
    {
        Reponse::ok(array_map([LivrePresenterV1::class, 'presenter'], LivreModel::lister()));
    }

    public static function lire($id): void
    {
        $id = (int) $id;
        $livre = LivreModel::trouver($id);
        if ($livre === null) {
            Reponse::erreur('Livre introuvable', 404);
            return;
        }
        Reponse::ok(LivrePresenterV1::presenter($livre));
    }

    public static function creer(): void
    {
        if (!Reponse::autoriserGestion()) return;
        $donnees = Reponse::corpsJson();
        if ($donnees === null) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }
        $erreurs = LivreModel::valider($donnees);
        if ($erreurs) {
            Reponse::erreur(self::messageErreurs($erreurs), 400);
            return;
        }
        $id = LivreModel::creer($donnees);
        journal('Livre ajouté via API', 'livre', $id);
        Flight::response()->header('Location', "/api/v1/livres/$id");
        Reponse::ok(LivrePresenterV1::presenter(LivreModel::trouver($id)), 201);
    }

    public static function modifier($id): void
    {
        $id = (int) $id;
        if (!Reponse::autoriserGestion()) return;
        if (LivreModel::trouver($id) === null) {
            Reponse::erreur('Livre introuvable', 404);
            return;
        }
        $donnees = Reponse::corpsJson();
        if ($donnees === null) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }
        $erreurs = LivreModel::valider($donnees);
        if ($erreurs) {
            Reponse::erreur(self::messageErreurs($erreurs), 400);
            return;
        }
        LivreModel::modifier($id, $donnees);
        journal('Livre modifié via API', 'livre', $id);
        Reponse::ok(LivrePresenterV1::presenter(LivreModel::trouver($id)));
    }

    public static function supprimer($id): void
    {
        $id = (int) $id;
        if (!Reponse::autoriserGestion()) return;
        if (!LivreModel::supprimer($id)) {
            Reponse::erreur('Livre introuvable', 404);
            return;
        }
        journal('Livre placé dans la corbeille via API', 'livre', $id);
        Reponse::aucuneContenu();
    }

    private static function messageErreurs(array $erreurs): string
    {
        return implode(' ', array_map(static fn ($champ, $message) => "$champ : $message", array_keys($erreurs), $erreurs));
    }
}

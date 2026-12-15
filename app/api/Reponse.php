<?php

class Reponse
{
    public static function corpsJson(): ?array
    {
        $donnees = json_decode(Flight::request()->getBody(), true);
        return is_array($donnees) ? $donnees : null;
    }

    public static function ok($donnees, int $code = 200): void
    {
        Flight::json($donnees, $code);
    }

    public static function erreur(string $message, int $code): void
    {
        Flight::json(['erreur' => $message], $code);
    }

    public static function erreurV2(string $code, string $message, int $statut, array $champs = []): void
    {
        Flight::json(['erreur' => ['code' => $code, 'message' => $message, 'champs' => (object) $champs]], $statut);
    }

    public static function autoriserGestion(bool $v2 = false): bool
    {
        if (moi() === null) {
            $v2 ? self::erreurV2('AUTHENTIFICATION', 'Authentification requise', 401) : self::erreur('Authentification requise', 401);
            return false;
        }
        if (!est_gestion()) {
            $v2 ? self::erreurV2('AUTORISATION', 'Accès réservé à la gestion', 403) : self::erreur('Accès réservé à la gestion', 403);
            return false;
        }
        return true;
    }

    public static function aucuneContenu(): void
    {
        Flight::response()->clearBody()->status(204);
    }
}

<?php

class Reponse
{
    public static function ok($donnees, int $code = 200): void
    {
        Flight::json($donnees, $code);
    }

    public static function erreur(string $message, int $code): void
    {
        Flight::json(['erreur' => $message], $code);
    }
}

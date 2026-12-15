<?php

class LivrePresenterV1
{
    public static function presenter(array $livre): array
    {
        return array_intersect_key($livre, array_flip(['id', 'titre', 'auteur', 'categorie_id', 'categorie', 'stock']));
    }
}

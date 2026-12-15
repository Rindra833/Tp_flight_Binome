<?php

class LivrePresenterV2
{
    public static function presenter(array $livre): array
    {
        return [
            'id' => (int) $livre['id'],
            'titre' => $livre['titre'],
            'auteur' => $livre['auteur'],
            'categorie' => [
                'id' => (int) $livre['categorie_id'],
                'nom' => $livre['categorie'],
            ],
            'stock' => (int) $livre['stock'],
        ];
    }
}

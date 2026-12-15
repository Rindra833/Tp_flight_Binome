<?php

/** Accès partagé aux livres visibles dans le catalogue. */
class LivreModel
{
    public static function lister(?int $categorieId = null, ?int $limite = null, int $decalage = 0): array
    {
        $sql = 'SELECT l.id, l.titre, l.auteur, l.categorie_id, c.nom AS categorie, l.stock
                FROM livres l JOIN categories c ON c.id = l.categorie_id
                WHERE l.supprime_le IS NULL';
        $parametres = [];

        if ($categorieId !== null) {
            $sql .= ' AND l.categorie_id = ?';
            $parametres[] = $categorieId;
        }

        $sql .= ' ORDER BY l.titre, l.id';
        if ($limite !== null) {
            $sql .= ' LIMIT ? OFFSET ?';
            $parametres[] = $limite;
            $parametres[] = max(0, $decalage);
        }

        return q($sql, $parametres)->fetchAll();
    }

    public static function compter(?int $categorieId = null): int
    {
        $sql = 'SELECT COUNT(*) FROM livres WHERE supprime_le IS NULL';
        $parametres = [];
        if ($categorieId !== null) {
            $sql .= ' AND categorie_id = ?';
            $parametres[] = $categorieId;
        }
        return (int) q($sql, $parametres)->fetchColumn();
    }

    public static function trouver(int $id, bool $inclureCorbeille = false): ?array
    {
        $sql = 'SELECT l.*, c.nom AS categorie
                    FROM livres l JOIN categories c ON c.id = l.categorie_id
                    WHERE l.id = ?';
        if (!$inclureCorbeille) {
            $sql .= ' AND l.supprime_le IS NULL';
        }
        $livre = q($sql, [$id])->fetch();
        return $livre ?: null;
    }
}

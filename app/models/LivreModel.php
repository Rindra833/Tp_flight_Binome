<?php

/** Accès partagé aux livres visibles dans le catalogue. */
class LivreModel
{
    public static function valider(array $donnees): array
    {
        $erreurs = [];
        if (!isset($donnees['titre']) || !is_string($donnees['titre']) || trim($donnees['titre']) === '') {
            $erreurs['titre'] = 'Le titre est obligatoire.';
        }
        if (!isset($donnees['auteur']) || !is_string($donnees['auteur']) || trim($donnees['auteur']) === '') {
            $erreurs['auteur'] = 'L’auteur est obligatoire.';
        }

        $stock = filter_var($donnees['stock'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1000]]);
        if ($stock === false) {
            $erreurs['stock'] = 'Le stock doit être un entier entre 0 et 1000.';
        }

        $categorieId = filter_var($donnees['categorie_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($categorieId === false || !q('SELECT 1 FROM categories WHERE id = ?', [$categorieId])->fetchColumn()) {
            $erreurs['categorie_id'] = 'Choisissez une catégorie valide.';
        }

        return $erreurs;
    }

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

    public static function rechercherCatalogue(bool $corbeille, string $recherche, ?int $categorieId, bool $disponible, bool $stockBas, string $tri, string $sens, int $limite, int $decalage): array
    {
        [$from, $parametres] = self::conditionsCatalogue($corbeille, $recherche, $categorieId, $disponible, $stockBas);
        $tris = ['titre' => 'l.titre', 'auteur' => 'l.auteur', 'categorie' => 'c.nom', 'stock' => 'l.stock'];
        $colonneTri = $tris[$tri] ?? $tris['titre'];
        $ordre = strtolower($sens) === 'desc' ? 'DESC' : 'ASC';
        return q("SELECT l.*, c.nom AS categorie $from ORDER BY $colonneTri $ordre LIMIT ? OFFSET ?",
            [...$parametres, $limite, max(0, $decalage)])->fetchAll();
    }

    public static function compterCatalogue(bool $corbeille, string $recherche, ?int $categorieId, bool $disponible, bool $stockBas): int
    {
        [$from, $parametres] = self::conditionsCatalogue($corbeille, $recherche, $categorieId, $disponible, $stockBas);
        return (int) q("SELECT COUNT(*) $from", $parametres)->fetchColumn();
    }

    public static function categories(): array
    {
        return q('SELECT * FROM categories ORDER BY nom')->fetchAll();
    }

    public static function classement(): array
    {
        return q('SELECT l.id, l.titre, c.nom AS categorie, COUNT(e.id) AS total FROM livres l
            JOIN categories c ON c.id = l.categorie_id LEFT JOIN emprunts e ON e.livre_id = l.id
            WHERE l.supprime_le IS NULL GROUP BY l.id ORDER BY total DESC, l.titre LIMIT 10')->fetchAll();
    }

    public static function historiqueEmprunts(int $livreId): array
    {
        return q('SELECT e.*, c.nom, c.prenom FROM emprunts e JOIN clients c ON c.id = e.client_id
            WHERE e.livre_id = ? ORDER BY e.id DESC LIMIT 20', [$livreId])->fetchAll();
    }

    public static function clientsActifs(): array
    {
        return q('SELECT * FROM clients WHERE supprime_le IS NULL ORDER BY nom')->fetchAll();
    }

    public static function ajouterCategorie(string $nom): bool
    {
        $nom = trim($nom);
        if ($nom === '' || q('SELECT 1 FROM categories WHERE nom = ?', [$nom])->fetch()) {
            return false;
        }
        q('INSERT INTO categories (nom) VALUES (?)', [$nom]);
        return true;
    }

    private static function conditionsCatalogue(bool $corbeille, string $recherche, ?int $categorieId, bool $disponible, bool $stockBas): array
    {
        $from = 'FROM livres l JOIN categories c ON c.id = l.categorie_id WHERE l.supprime_le IS '
            . ($corbeille ? 'NOT NULL' : 'NULL') . " AND (l.titre || ' ' || l.auteur) LIKE ?";
        $parametres = ['%' . $recherche . '%'];
        if ($categorieId !== null) {
            $from .= ' AND c.id = ?';
            $parametres[] = $categorieId;
        }
        if ($disponible) $from .= ' AND l.stock > 0';
        if ($stockBas) {
            $from .= ' AND l.stock <= ?';
            $parametres[] = SEUIL_STOCK_BAS;
        }
        return [$from, $parametres];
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

    public static function creer(array $donnees, ?string $requeteId = null, ?bool &$cree = null): int
    {
        $requeteId ??= bin2hex(random_bytes(16));
        $resultat = q('INSERT INTO livres (requete_id, titre, auteur, categorie_id, stock) VALUES (?, ?, ?, ?, ?)
                       ON CONFLICT(requete_id) DO NOTHING', [
            $requeteId, trim($donnees['titre']), trim($donnees['auteur']),
            (int) $donnees['categorie_id'], (int) $donnees['stock'],
        ]);
        $cree = $resultat->rowCount() === 1;
        return (int) q('SELECT id FROM livres WHERE requete_id = ?', [$requeteId])->fetchColumn();
    }

    public static function modifier(int $id, array $donnees): bool
    {
        return q('UPDATE livres SET titre = ?, auteur = ?, categorie_id = ?, stock = ? WHERE id = ? AND supprime_le IS NULL', [
            trim($donnees['titre']), trim($donnees['auteur']), (int) $donnees['categorie_id'],
            (int) $donnees['stock'], $id,
        ])->rowCount() > 0;
    }

    /** La suppression suit la corbeille de l'application pour préserver l'historique. */
    public static function supprimer(int $id): bool
    {
        return q("UPDATE livres SET supprime_le = datetime('now') WHERE id = ? AND supprime_le IS NULL", [$id])->rowCount() > 0;
    }
}

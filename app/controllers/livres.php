<?php
Flight::route('GET /livres', function () {
    $corbeille = get('corbeille') === '1';
    if ($corbeille) exiger_gestion();
    $from = 'FROM livres l JOIN categories c ON c.id = l.categorie_id WHERE l.supprime_le IS '
        . ($corbeille ? 'NOT NULL' : 'NULL') . " AND (l.titre || ' ' || l.auteur) LIKE ?";
    $p = ['%' . get('recherche') . '%'];
    if (get('categorie') !== '') { $from .= ' AND c.id = ?'; $p[] = (int) get('categorie'); }
    if (get('disponible') === '1') $from .= ' AND l.stock > 0';
    if (get('stock_bas') === '1') { $from .= ' AND l.stock <= ?'; $p[] = SEUIL_STOCK_BAS; }
    $r = paginer('SELECT l.*, c.nom AS categorie', $from, $p,
        ['titre' => 'l.titre', 'auteur' => 'l.auteur', 'categorie' => 'c.nom', 'stock' => 'l.stock'], 'titre');
    $categories = q('SELECT * FROM categories ORDER BY nom')->fetchAll();
    $erreurCategorie = $_SESSION['erreur_categorie'] ?? null;
    $ancienneCategorie = $_SESSION['ancienne_categorie'] ?? '';
    unset($_SESSION['erreur_categorie'], $_SESSION['ancienne_categorie']);
    vue('livres/liste', $corbeille ? 'Corbeille des livres' : 'Livres', compact('r', 'categories', 'corbeille', 'erreurCategorie', 'ancienneCategorie'), ['Livres' => '/livres']);
});

Flight::route('GET /classement', function () {
    $lignes = q('SELECT l.id, l.titre, c.nom AS categorie, COUNT(e.id) AS total FROM livres l
        JOIN categories c ON c.id = l.categorie_id LEFT JOIN emprunts e ON e.livre_id = l.id
        WHERE l.supprime_le IS NULL GROUP BY l.id ORDER BY total DESC, l.titre LIMIT 10')->fetchAll();
    vue('livres/classement', 'Classement', compact('lignes'));
});

function livre_ou_404($id): array
{
    return q('SELECT l.*, c.nom AS categorie FROM livres l JOIN categories c ON c.id = l.categorie_id WHERE l.id = ?', [$id])->fetch() ?: introuvable();
}

function formulaire_livre(?array $livre): void
{
    $erreurs = [];
    $requeteId = post('requete_id') ?: bin2hex(random_bytes(16));
    $categories = q('SELECT * FROM categories ORDER BY nom')->fetchAll();
    if (Flight::request()->method === 'POST') {
        $stock = filter_var(post('stock'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1000]]);
        if (post('titre') === '') $erreurs['titre'] = 'Le titre est obligatoire.';
        if (post('auteur') === '') $erreurs['auteur'] = 'L’auteur est obligatoire.';
        if ($stock === false) $erreurs['stock'] = 'Le stock doit être un entier entre 0 et 1000.';
        if (!in_array((int) post('categorie_id'), array_map('intval', array_column($categories, 'id')), true)) $erreurs['categorie_id'] = 'Choisissez une catégorie valide.';
        if (!$erreurs) {
            $v = [post('titre'), post('auteur'), (int) post('categorie_id'), $stock];
            if ($livre) {
                q('UPDATE livres SET titre = ?, auteur = ?, categorie_id = ?, stock = ? WHERE id = ?', [...$v, $livre['id']]);
                aller('/livres/' . $livre['id'], 'Livre modifié.');
            }
            $creation = q('INSERT INTO livres (requete_id, titre, auteur, categorie_id, stock) VALUES (?, ?, ?, ?, ?)
                           ON CONFLICT(requete_id) DO NOTHING', [$requeteId, ...$v]);
            $id = (int) q('SELECT id FROM livres WHERE requete_id = ?', [$requeteId])->fetchColumn();
            aller('/livres/' . $id, $creation->rowCount() ? 'Livre ajouté.' : 'Livre déjà enregistré.');
        }
    }
    vue('livres/formulaire', $livre ? 'Modifier le livre' : 'Nouveau livre', compact('livre', 'categories', 'erreurs', 'requeteId'), ['Livres' => '/livres']);
}

Flight::route('GET|POST /livres/nouveau', function () {
    exiger_gestion();
    formulaire_livre(null);
});

Flight::route('GET|POST /livres/@id:[0-9]+/modifier', function ($id) {
    exiger_gestion();
    formulaire_livre(livre_ou_404($id));
});

Flight::route('GET /livres/@id:[0-9]+', function ($id) {
    $livre = livre_ou_404($id);
    if ($livre['supprime_le'] && !est_gestion()) introuvable();
    // L'historique contient des noms : réservé à la gestion
    $historique = est_gestion() ? q('SELECT e.*, c.nom, c.prenom FROM emprunts e JOIN clients c ON c.id = e.client_id
        WHERE e.livre_id = ? ORDER BY e.id DESC LIMIT 20', [$id])->fetchAll() : [];
    $clients = est_gestion() ? q('SELECT * FROM clients WHERE supprime_le IS NULL ORDER BY nom')->fetchAll() : [];
    $requeteId = bin2hex(random_bytes(16));
    vue('livres/detail', $livre['titre'], compact('livre', 'historique', 'clients', 'requeteId'), ['Livres' => '/livres']);
});

Flight::route('POST /categories', function () {
    exiger_gestion();
    $nom = post('nom');
    if ($nom === '' || q('SELECT 1 FROM categories WHERE nom = ?', [$nom])->fetch()) {
        $_SESSION['erreur_categorie'] = 'Saisissez un nom non vide et non déjà utilisé.';
        $_SESSION['ancienne_categorie'] = $nom;
        aller('/livres');
    }
    q('INSERT INTO categories (nom) VALUES (?)', [$nom]);
    aller('/livres', 'Catégorie ajoutée.');
});

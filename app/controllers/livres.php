<?php
Flight::route('GET /livres', function () {
    $corbeille = get('corbeille') === '1';
    if ($corbeille) exiger_gestion();
    $recherche = get('recherche');
    $categorie = get('categorie') === '' ? null : (int) get('categorie');
    $disponible = get('disponible') === '1';
    $stockBas = get('stock_bas') === '1';
    $tri = in_array(get('tri'), ['titre', 'auteur', 'categorie', 'stock'], true) ? get('tri') : 'titre';
    $sens = get('sens') === 'desc' ? 'desc' : 'asc';
    $total = LivreModel::compterCatalogue($corbeille, $recherche, $categorie, $disponible, $stockBas);
    $pages = max(1, (int) ceil($total / PAR_PAGE));
    $page = min($pages, max(1, (int) get('page')));
    $lignes = LivreModel::rechercherCatalogue($corbeille, $recherche, $categorie, $disponible, $stockBas, $tri, $sens, PAR_PAGE, ($page - 1) * PAR_PAGE);
    $r = compact('lignes', 'total', 'pages', 'page');
    $categories = LivreModel::categories();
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
    return LivreModel::trouver((int) $id, true) ?: introuvable();
}

function formulaire_livre(?array $livre): void
{
    $erreurs = [];
    $requeteId = post('requete_id') ?: bin2hex(random_bytes(16));
    $categories = LivreModel::categories();
    if (Flight::request()->method === 'POST') {
        $donnees = [
            'titre' => post('titre'), 'auteur' => post('auteur'),
            'categorie_id' => post('categorie_id'), 'stock' => post('stock'),
        ];
        $erreurs = LivreModel::valider($donnees);
        if (!$erreurs) {
            if ($livre) {
                LivreModel::modifier((int) $livre['id'], $donnees);
                aller('/livres/' . $livre['id'], 'Livre modifié.');
            }
            $cree = false;
            $id = LivreModel::creer($donnees, $requeteId, $cree);
            aller('/livres/' . $id, $cree ? 'Livre ajouté.' : 'Livre déjà enregistré.');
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

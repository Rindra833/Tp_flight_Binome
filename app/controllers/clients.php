<?php
Flight::route('GET /clients', function () {
    exiger_gestion();
    $corbeille = get('corbeille') === '1';
    $from = 'FROM clients WHERE supprime_le IS ' . ($corbeille ? 'NOT NULL' : 'NULL')
        . " AND (nom || ' ' || prenom || ' ' || COALESCE(telephone, '')) LIKE ?";
    $r = paginer('SELECT *', $from, ['%' . get('recherche') . '%'], ['nom' => 'nom', 'prenom' => 'prenom'], 'nom');
    vue('clients/liste', $corbeille ? 'Corbeille des clients' : 'Clients', compact('r', 'corbeille'), ['Clients' => '/clients']);
});

function formulaire_client(?array $client): void
{
    $erreurs = [];
    $requeteId = post('requete_id') ?: bin2hex(random_bytes(16));
    if (Flight::request()->method === 'POST') {
        $v = [post('nom'), post('prenom'), post('telephone')];
        if ($v[0] === '') $erreurs['nom'] = 'Le nom est obligatoire.';
        if ($v[1] === '') $erreurs['prenom'] = 'Le prénom est obligatoire.';
        if ($v[2] !== '' && !preg_match('/^[0-9 +]{8,20}$/', $v[2])) $erreurs['telephone'] = 'Saisissez 8 à 20 chiffres, espaces ou signes +.';
        if (!$erreurs) {
            if ($client) {
                q('UPDATE clients SET nom = ?, prenom = ?, telephone = ? WHERE id = ?', [...$v, $client['id']]);
                aller('/clients/' . $client['id'], 'Client modifié.');
            }
            $creation = q('INSERT INTO clients (requete_id, nom, prenom, telephone) VALUES (?, ?, ?, ?)
                           ON CONFLICT(requete_id) DO NOTHING', [$requeteId, ...$v]);
            $id = (int) q('SELECT id FROM clients WHERE requete_id = ?', [$requeteId])->fetchColumn();
            aller('/clients/' . $id, $creation->rowCount() ? 'Client ajouté.' : 'Client déjà enregistré.');
        }
    }
    vue('clients/formulaire', $client ? 'Modifier le client' : 'Nouveau client', compact('client', 'erreurs', 'requeteId'), ['Clients' => '/clients']);
}

function client_ou_404($id): array
{
    return q('SELECT * FROM clients WHERE id = ?', [$id])->fetch() ?: introuvable();
}

Flight::route('GET|POST /clients/nouveau', function () {
    exiger_gestion();
    formulaire_client(null);
});

Flight::route('GET|POST /clients/@id:[0-9]+/modifier', function ($id) {
    exiger_gestion();
    formulaire_client(client_ou_404($id));
});

Flight::route('GET /clients/@id:[0-9]+', function ($id) {
    exiger_gestion();
    calculer_penalites();
    $client = client_ou_404($id);
    $emprunts = q('SELECT e.*, l.titre, p.montant, p.payee_le, p.id AS penalite_id FROM emprunts e
        JOIN livres l ON l.id = e.livre_id LEFT JOIN penalites p ON p.emprunt_id = e.id
        WHERE e.client_id = ? ORDER BY e.id DESC', [$id])->fetchAll();
    vue('clients/detail', $client['prenom'] . ' ' . $client['nom'], compact('client', 'emprunts'), ['Clients' => '/clients']);
});

// Corbeille commune aux clients et aux livres
function gerer_suppression(string $table, $id, string $action): void
{
    $u = $action === 'definitif' ? exiger('administrateur') : exiger_gestion();
    $ligne = q("SELECT * FROM $table WHERE id = ?", [$id])->fetch() ?: introuvable();
    $colonne = $table === 'clients' ? 'client_id' : 'livre_id';
    $nom = $table === 'clients' ? $ligne['prenom'] . ' ' . $ligne['nom'] : $ligne['titre'];

    if (Flight::request()->method !== 'POST') {
        $libelle = $table === 'clients' ? 'Clients' : 'Livres';
        vue('confirmation', 'Confirmer', compact('nom', 'action'), [$libelle => "/$table", $nom => "/$table/$id"]);
        return;
    }
    if ($action === 'supprimer') {
        if (q("SELECT 1 FROM emprunts e LEFT JOIN penalites p ON p.emprunt_id = e.id
               WHERE e.$colonne = ? AND (e.date_retour IS NULL OR (p.id IS NOT NULL AND p.payee_le IS NULL))", [$id])->fetch()) {
            aller("/$table/$id", 'Suppression refusée : emprunt en cours ou pénalité impayée.', 'erreur');
        }
        q("UPDATE $table SET supprime_le = datetime('now') WHERE id = ?", [$id]);
    } elseif (!$ligne['supprime_le']) {
        aller("/$table/$id", 'Mettez d\'abord l\'élément à la corbeille.', 'erreur');
    } elseif ($action === 'restaurer') {
        q("UPDATE $table SET supprime_le = NULL WHERE id = ?", [$id]);
    } else {
        if (q("SELECT 1 FROM emprunts WHERE $colonne = ?", [$id])->fetch()) {
            aller("/$table?corbeille=1", 'Impossible : cet élément a un historique d\'emprunts.', 'erreur');
        }
        q("DELETE FROM $table WHERE id = ?", [$id]);
    }
    journal("$action $table #$id ($nom)", $table, (int) $id);
    aller($action === 'definitif' ? "/$table?corbeille=1" : "/$table", 'Action effectuée.');
}

Flight::route('GET|POST /@table:clients|livres/@id:[0-9]+/@action:supprimer|restaurer|definitif', function ($table, $id, $action) {
    gerer_suppression($table, $id, $action);
});

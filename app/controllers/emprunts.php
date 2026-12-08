<?php
Flight::route('POST /livres/@id:[0-9]+/emprunter', function ($id) {
    $u = exiger();
    calculer_penalites();
    // Un utilisateur n'emprunte que pour lui-même
    $client = est_gestion() ? (int) post('client_id') : (int) $u['client_id'];
    $retour = "/livres/$id";
    if (!q('SELECT 1 FROM clients WHERE id = ? AND supprime_le IS NULL', [$client])->fetch()) {
        aller($retour, 'Aucune fiche client active.', 'erreur');
    }
    if (q('SELECT 1 FROM penalites p JOIN emprunts e ON e.id = p.emprunt_id WHERE e.client_id = ? AND p.payee_le IS NULL', [$client])->fetch()) {
        aller($retour, 'Emprunt bloqué : une pénalité est impayée.', 'erreur');
    }
    $db = Flight::db();
    $db->beginTransaction();
    if (q('UPDATE livres SET stock = stock - 1 WHERE id = ? AND stock > 0 AND supprime_le IS NULL', [$id])->rowCount() !== 1) {
        $db->rollBack();
        aller($retour, 'Livre indisponible.', 'erreur');
    }
    q("INSERT INTO emprunts (client_id, livre_id, date_retour_prevue) VALUES (?, ?, date('now', '+" . DUREE_EMPRUNT . " days'))", [$client, $id]);
    $db->commit();
    aller($retour, 'Emprunt enregistré, retour prévu dans ' . DUREE_EMPRUNT . ' jours.');
});

Flight::route('GET /emprunts', function () {
    $u = exiger();
    calculer_penalites();
    $from = 'FROM emprunts e JOIN livres l ON l.id = e.livre_id JOIN clients c ON c.id = e.client_id
             LEFT JOIN penalites p ON p.emprunt_id = e.id WHERE 1 = 1';
    $p = [];
    if (!est_gestion()) { $from .= ' AND c.utilisateur_id = ?'; $p[] = $u['id']; }
    $filtres = [
        'en_cours' => ' AND e.date_retour IS NULL',
        'retard' => " AND e.date_retour IS NULL AND e.date_retour_prevue < date('now')",
        'impaye' => ' AND p.id IS NOT NULL AND p.payee_le IS NULL',
    ];
    $from .= $filtres[get('etat')] ?? '';
    $r = paginer('SELECT e.*, l.titre, c.nom, c.prenom, p.montant, p.payee_le, p.id AS penalite_id', $from, $p,
        ['date' => 'e.date_retour_prevue', 'titre' => 'l.titre', 'client' => 'c.nom'], 'date');
    vue('emprunts', 'Emprunts', compact('r'));
});

Flight::route('POST /emprunts/@id:[0-9]+/retour', function ($id) {
    exiger_gestion();
    $db = Flight::db();
    $db->beginTransaction();
    if (q("UPDATE emprunts SET date_retour = date('now') WHERE id = ? AND date_retour IS NULL", [$id])->rowCount() === 1) {
        q('UPDATE livres SET stock = stock + 1 WHERE id = (SELECT livre_id FROM emprunts WHERE id = ?)', [$id]);
    }
    $db->commit();
    calculer_penalites();
    aller('/emprunts', 'Retour enregistré.');
});

Flight::route('POST /penalites/@id:[0-9]+/payer', function ($id) {
    exiger_gestion();
    calculer_penalites();
    // Paiement possible seulement après le retour du livre
    $n = q("UPDATE penalites SET payee_le = datetime('now') WHERE id = ? AND payee_le IS NULL
            AND emprunt_id IN (SELECT id FROM emprunts WHERE date_retour IS NOT NULL)", [$id])->rowCount();
    $n ? aller('/emprunts', 'Pénalité payée.') : aller('/emprunts', 'Enregistrez d\'abord le retour.', 'erreur');
});

<?php
function changer_statut_emprunt_groupe(int $groupe, string $nouveau): bool
{
    $ancien = q('SELECT statut FROM emprunts_groupes WHERE id = ?', [$groupe])->fetchColumn();
    $transitions = ['en_cours' => ['termine', 'annule'], 'termine' => [], 'annule' => []];
    if ($ancien === false || !in_array($nouveau, $transitions[$ancien] ?? [], true)) return false;
    if ($nouveau === 'annule' && !est_gestion()) return false;
    if ($nouveau === 'termine' && q('SELECT 1 FROM emprunts WHERE groupe_id = ? AND date_retour IS NULL', [$groupe])->fetch()) return false;
    $n = q('UPDATE emprunts_groupes SET statut = ? WHERE id = ? AND statut = ?', [$nouveau, $groupe, $ancien])->rowCount();
    if ($n !== 1) return false;
    q('INSERT INTO historique_statuts_emprunts (groupe_id, ancien_statut, nouveau_statut, utilisateur_id) VALUES (?, ?, ?, ?)',
        [$groupe, $ancien, $nouveau, $_SESSION['id'] ?? null]);
    journal_audit('statut du prêt : ' . $ancien . ' → ' . $nouveau, 'emprunt_groupe', $groupe);
    return true;
}

function creer_emprunt_groupe(int $client, array $livres, string $requeteId = ''): ?string
{
    if (!$livres || count(array_unique($livres)) !== count($livres)) {
        return 'Sélectionnez au moins un livre, sans doublon.';
    }
    if (!q('SELECT 1 FROM clients WHERE id = ? AND supprime_le IS NULL', [$client])->fetch()) {
        return 'Aucune fiche client active.';
    }
    if (q('SELECT 1 FROM penalites p JOIN emprunts e ON e.id = p.emprunt_id WHERE e.client_id = ? AND p.payee_le IS NULL', [$client])->fetch()) {
        return 'Emprunt bloqué : une pénalité est impayée.';
    }

    $db = Flight::db();
    $db->beginTransaction();
    try {
        if ($requeteId !== '' && q('SELECT 1 FROM emprunts_groupes WHERE requete_id = ?', [$requeteId])->fetch()) {
            $db->commit();
            return null;
        }
        q('INSERT INTO emprunts_groupes (requete_id, client_id) VALUES (?, ?)', [$requeteId ?: null, $client]);
        $groupe = (int) $db->lastInsertId();
        q("INSERT INTO historique_statuts_emprunts (groupe_id, ancien_statut, nouveau_statut, utilisateur_id)
           VALUES (?, NULL, 'en_cours', ?)", [$groupe, $_SESSION['id'] ?? null]);
        foreach ($livres as $livre) {
            if (q('UPDATE livres SET stock = stock - 1 WHERE id = ? AND stock > 0 AND supprime_le IS NULL', [$livre])->rowCount() !== 1) {
                $db->rollBack();
                return 'Un livre sélectionné est indisponible.';
            }
            $details = q('SELECT titre, auteur FROM livres WHERE id = ?', [$livre])->fetch();
            q("INSERT INTO emprunts (groupe_id, client_id, livre_id, titre_livre, auteur_livre, date_retour_prevue)
               VALUES (?, ?, ?, ?, ?, date('now', '+" . DUREE_EMPRUNT . " days'))",
                [$groupe, $client, $livre, $details['titre'], $details['auteur']]);
        }
        $db->commit();
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        throw $e;
    }
    return null;
}

Flight::route('POST /livres/@id:[0-9]+/emprunter', function ($id) {
    $u = exiger();
    calculer_penalites();
    // Un utilisateur n'emprunte que pour lui-même
    $client = est_gestion() ? (int) post('client_id') : (int) $u['client_id'];
    $erreur = creer_emprunt_groupe($client, [(int) $id], post('requete_id'));
    $erreur
        ? aller("/livres/$id", $erreur, 'erreur')
        : aller("/livres/$id", 'Emprunt enregistré, retour prévu dans ' . DUREE_EMPRUNT . ' jours.');
});

Flight::route('POST /emprunts/groupes', function () {
    $u = exiger();
    calculer_penalites();
    $client = est_gestion() ? (int) post('client_id') : (int) $u['client_id'];
    $valeurs = $_POST['livres'] ?? [];
    $livres = [];
    $erreurs = [];
    if (!is_array($valeurs) || !$valeurs) {
        $erreurs['livres'] = 'Sélectionnez au moins un livre.';
    } else {
        foreach ($valeurs as $valeur) {
            $livre = filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($livre === false) { $erreurs['livres'] = 'Sélection de livres invalide.'; break; }
            $livres[] = $livre;
        }
    }
    if (!$erreurs) {
        $erreur = creer_emprunt_groupe($client, $livres, post('requete_id'));
        if ($erreur) {
            $champ = est_gestion() && (str_starts_with($erreur, 'Aucune fiche') || str_contains($erreur, 'pénalité'))
                ? 'client_id' : 'livres';
            $erreurs[$champ] = $erreur;
        }
    }
    if ($erreurs) {
        formulaire_nouvel_emprunt($erreurs, $livres, $client, post('requete_id'));
        return;
    }
    aller('/emprunts', count($livres) . ' livre(s) emprunté(s). Retour prévu dans ' . DUREE_EMPRUNT . ' jours.');
});

function formulaire_nouvel_emprunt(array $erreurs = [], array $selection = [], int $clientSelection = 0, string $requeteId = ''): void
{
    $requeteId = $requeteId ?: bin2hex(random_bytes(16));
    $selection = array_values(array_unique(array_map('intval', $selection)));
    $params = [];
    $selectionSql = '';
    if ($selection) {
        $selectionSql = ' OR id IN (' . implode(',', array_fill(0, count($selection), '?')) . ')';
        $params = $selection;
    }
    $livres = q("SELECT id, titre, auteur, stock FROM livres
        WHERE supprime_le IS NULL AND (stock > 0$selectionSql) ORDER BY titre", $params)->fetchAll();
    $clients = est_gestion()
        ? q('SELECT id, nom, prenom FROM clients WHERE supprime_le IS NULL ORDER BY nom, prenom')->fetchAll()
        : [];
    vue('emprunts/nouveau', 'Nouvel emprunt', compact('livres', 'clients', 'erreurs', 'selection', 'clientSelection', 'requeteId'), ['Emprunts' => '/emprunts']);
}

Flight::route('GET /emprunts/nouveau', function () {
    exiger();
    formulaire_nouvel_emprunt();
});

Flight::route('GET /emprunts', function () {
    $u = exiger();
    calculer_penalites();
    $from = 'FROM emprunts_groupes g JOIN clients c ON c.id = g.client_id WHERE 1 = 1';
    $p = [];
    $erreurs = [];
    $debut = get('debut');
    $fin = get('fin');
    $dateValide = static function (string $date): bool {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m)) return false;
        return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
    };
    if ($debut !== '' && !$dateValide($debut)) { $erreurs[] = 'Date de début invalide.'; $debut = ''; }
    if ($fin !== '' && !$dateValide($fin)) { $erreurs[] = 'Date de fin invalide.'; $fin = ''; }
    if ($debut !== '' && $fin !== '' && $debut > $fin) {
        $erreurs[] = 'La date de début doit précéder la date de fin.';
        $debut = $fin = '';
    }
    if (!est_gestion()) { $from .= ' AND c.utilisateur_id = ?'; $p[] = $u['id']; }
    if ($debut !== '') { $from .= ' AND date(g.date_emprunt) >= date(?)'; $p[] = $debut; }
    if ($fin !== '') { $from .= ' AND date(g.date_emprunt) <= date(?)'; $p[] = $fin; }
    $filtres = [
        'en_cours' => " AND g.statut = 'en_cours'",
        'retard' => " AND EXISTS (SELECT 1 FROM emprunts e WHERE e.groupe_id = g.id AND e.date_retour IS NULL AND e.date_retour_prevue < date('now'))",
        'impaye' => ' AND EXISTS (SELECT 1 FROM emprunts e JOIN penalites p ON p.emprunt_id = e.id WHERE e.groupe_id = g.id AND p.payee_le IS NULL)',
        'payee' => ' AND EXISTS (SELECT 1 FROM emprunts e JOIN penalites p ON p.emprunt_id = e.id WHERE e.groupe_id = g.id AND p.payee_le IS NOT NULL)',
    ];
    $from .= $filtres[get('etat')] ?? '';
    $select = "SELECT g.id, g.date_emprunt, g.statut, c.nom, c.prenom,
        (SELECT COUNT(*) FROM emprunts e WHERE e.groupe_id = g.id) AS nb_livres";
    $r = paginer($select, $from, $p,
        ['date' => 'g.date_emprunt', 'client' => 'c.nom', 'statut' => 'g.statut', 'livres' => 'nb_livres'], 'date');
    vue('emprunts', 'Emprunts', compact('r', 'debut', 'fin', 'erreurs'));
});

Flight::route('GET /emprunts/@id:[0-9]+', function ($id) {
    $u = exiger();
    calculer_penalites();
    $from = 'FROM emprunts_groupes g JOIN clients c ON c.id = g.client_id WHERE g.id = ?';
    $params = [(int) $id];
    if (!est_gestion()) { $from .= ' AND c.utilisateur_id = ?'; $params[] = $u['id']; }
    $groupe = q("SELECT g.*, c.nom, c.prenom,
        CASE WHEN g.statut = 'annule' THEN 'annule'
             WHEN EXISTS (SELECT 1 FROM emprunts e WHERE e.groupe_id = g.id AND e.date_retour IS NULL) THEN 'en_cours'
             ELSE 'termine' END AS etat $from", $params)->fetch() ?: introuvable();
    $lignes = q('SELECT e.*, COALESCE(e.titre_livre, l.titre) AS titre,
        COALESCE(e.auteur_livre, l.auteur) AS auteur, p.montant, p.payee_le, p.id AS penalite_id
        FROM emprunts e JOIN livres l ON l.id = e.livre_id
        LEFT JOIN penalites p ON p.emprunt_id = e.id WHERE e.groupe_id = ? ORDER BY e.id', [(int) $id])->fetchAll();
    $historique = q('SELECT h.*, u.email FROM historique_statuts_emprunts h
        LEFT JOIN utilisateurs u ON u.id = h.utilisateur_id WHERE h.groupe_id = ? ORDER BY h.id', [(int) $id])->fetchAll();
    vue('emprunts/detail', 'Détail du prêt', compact('groupe', 'lignes', 'historique'), ['Emprunts' => '/emprunts']);
});

Flight::route('POST /emprunts/@id:[0-9]+/annuler', function ($id) {
    exiger_gestion();
    $db = Flight::db();
    $db->beginTransaction();
    $groupe = q('SELECT statut FROM emprunts_groupes WHERE id = ?', [$id])->fetch();
    if (!$groupe) {
        $db->rollBack();
        introuvable();
    }
    if ($groupe['statut'] !== 'en_cours') {
        $db->rollBack();
        aller('/emprunts/' . $id, 'Seul un prêt en cours peut être annulé.', 'erreur');
    }
    $actifs = q('SELECT id, livre_id FROM emprunts WHERE groupe_id = ? AND date_retour IS NULL', [$id])->fetchAll();
    foreach ($actifs as $ligne) {
        q('UPDATE livres SET stock = stock + 1 WHERE id = ?', [$ligne['livre_id']]);
    }
    q("UPDATE emprunts SET date_retour = date('now') WHERE groupe_id = ? AND date_retour IS NULL", [$id]);
    if (!changer_statut_emprunt_groupe((int) $id, 'annule')) {
        $db->rollBack();
        aller('/emprunts/' . $id, 'Le changement de statut a été refusé.', 'erreur');
    }
    $db->commit();
    calculer_penalites();
    journal('annulation du prêt groupé', 'emprunt_groupe', (int) $id);
    aller('/emprunts/' . $id, 'Prêt annulé et livres remis en stock.');
});

Flight::route('POST /emprunts/@id:[0-9]+/retour', function ($id) {
    exiger_gestion();
    $db = Flight::db();
    $db->beginTransaction();
    $groupe = q('SELECT groupe_id FROM emprunts WHERE id = ?', [$id])->fetchColumn();
    if (q("UPDATE emprunts SET date_retour = date('now') WHERE id = ? AND date_retour IS NULL", [$id])->rowCount() === 1) {
        q('UPDATE livres SET stock = stock + 1 WHERE id = (SELECT livre_id FROM emprunts WHERE id = ?)', [$id]);
        if ($groupe && !q('SELECT 1 FROM emprunts WHERE groupe_id = ? AND date_retour IS NULL', [$groupe])->fetch()) {
            if (!changer_statut_emprunt_groupe((int) $groupe, 'termine')) {
                $db->rollBack();
                aller('/emprunts/' . $groupe, 'Le changement de statut a été refusé.', 'erreur');
            }
        }
    }
    $db->commit();
    calculer_penalites();
    aller($groupe ? '/emprunts/' . $groupe : '/emprunts', 'Retour enregistré.');
});

Flight::route('POST /penalites/@id:[0-9]+/payer', function ($id) {
    exiger_gestion();
    calculer_penalites();
    // Paiement possible seulement après le retour du livre
    $n = q("UPDATE penalites SET payee_le = datetime('now') WHERE id = ? AND payee_le IS NULL
            AND emprunt_id IN (SELECT id FROM emprunts WHERE date_retour IS NOT NULL)", [$id])->rowCount();
    $n ? aller('/emprunts', 'Pénalité payée.') : aller('/emprunts', 'Enregistrez d\'abord le retour.', 'erreur');
});

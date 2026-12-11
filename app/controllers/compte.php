<?php
Flight::route('GET /tableau-de-bord', function () {
    exiger_gestion();
    calculer_penalites();
    $jours = in_array(get('jours'), ['7', '30', '365'], true) ? (int) get('jours') : 30;
    $depuis = date('Y-m-d', strtotime("-$jours days"));
    $un = fn(string $sql, array $p = []) => (int) q($sql, $p)->fetchColumn();
    $aujourdhui = (string) q("SELECT date('now')")->fetchColumn();
    $urlAujourdhui = '/emprunts?' . http_build_query(['debut' => $aujourdhui, 'fin' => $aujourdhui]);
    $indicateurs = [
        'Prêts créés aujourd’hui' => [$un("SELECT COUNT(*) FROM emprunts_groupes WHERE date(date_emprunt) = date('now')"), $urlAujourdhui],
        'Prêts en cours' => [$un("SELECT COUNT(*) FROM emprunts_groupes WHERE statut = 'en_cours'"), '/emprunts?etat=en_cours'],
        'Prêts en retard' => [$un("SELECT COUNT(*) FROM emprunts_groupes g WHERE EXISTS
            (SELECT 1 FROM emprunts e WHERE e.groupe_id = g.id AND e.date_retour IS NULL AND e.date_retour_prevue < date('now'))"), '/emprunts?etat=retard'],
        'Livres au stock bas (≤ ' . SEUIL_STOCK_BAS . ')' => [$un('SELECT COUNT(*) FROM livres WHERE supprime_le IS NULL AND stock <= ?', [SEUIL_STOCK_BAS]), '/livres?stock_bas=1'],
        'Pénalités encaissées (Ar)' => [$un('SELECT COALESCE(SUM(montant), 0) FROM penalites WHERE payee_le IS NOT NULL'), '/emprunts?etat=payee'],
    ];
    $alertes = [];
    if ($indicateurs['Prêts en retard'][0] > 0) $alertes[] = ['icone' => '⏰', 'texte' => $indicateurs['Prêts en retard'][0] . ' prêt(s) en retard', 'url' => '/emprunts?etat=retard'];
    $stockBas = $indicateurs['Livres au stock bas (≤ ' . SEUIL_STOCK_BAS . ')'][0];
    if ($stockBas > 0) $alertes[] = ['icone' => '⚠️', 'texte' => $stockBas . ' livre(s) avec ' . SEUIL_STOCK_BAS . ' exemplaires disponibles ou moins', 'url' => '/livres?stock_bas=1'];
    $formatPeriode = $jours === 365 ? '%Y-%m' : '%Y-%m-%d';
    $uniteGraphique = $jours === 365 ? 'mois' : 'jour';
    $graphique = q("SELECT strftime('$formatPeriode', date_emprunt) AS periode, COUNT(*) AS total
        FROM emprunts_groupes WHERE date(date_emprunt) >= date(?) AND statut <> 'annule'
        GROUP BY periode ORDER BY periode", [$depuis])->fetchAll();
    vue('tableau', 'Tableau de bord', compact('indicateurs', 'alertes', 'graphique', 'jours', 'uniteGraphique'));
});

Flight::route('GET|POST /profil', function () {
    $u = exiger();
    $client = q('SELECT * FROM clients WHERE utilisateur_id = ?', [$u['id']])->fetch() ?: null;
    $erreurs = [];
    if (Flight::request()->method === 'POST') {
        $actuel = (string) ($_POST['actuel'] ?? '');
        $email = strtolower(post('email'));
        $nouveau = (string) ($_POST['nouveau'] ?? '');
        $sensible = $email !== $u['email'] || $nouveau !== '';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs['email'] = 'Adresse e-mail invalide.';
        elseif (q('SELECT 1 FROM utilisateurs WHERE id <> ? AND (email = ? OR email_en_attente = ?)',
            [$u['id'], $email, $email])->fetch()) $erreurs['email'] = 'Cette adresse ne peut pas être utilisée.';
        if ($sensible && !password_verify($actuel, $u['mot_de_passe'])) $erreurs['actuel'] = 'Mot de passe actuel incorrect.';
        if ($nouveau !== '') foreach (erreurs_mot_de_passe($nouveau) as $message) $erreurs['nouveau'] = $message;
        if ($client && post('nom') === '') $erreurs['nom'] = 'Le nom est obligatoire.';
        if ($client && post('prenom') === '') $erreurs['prenom'] = 'Le prénom est obligatoire.';
        if ($client && post('telephone') !== '' && !preg_match('/^[0-9 +]{8,20}$/', post('telephone'))) {
            $erreurs['telephone'] = 'Saisissez 8 à 20 chiffres, espaces ou signes +.';
        }
        if (!$erreurs) {
            q('INSERT INTO preferences_utilisateur (utilisateur_id, langue, notifications) VALUES (?, ?, ?)
               ON CONFLICT(utilisateur_id) DO UPDATE SET langue = excluded.langue, notifications = excluded.notifications',
                [$u['id'], post('langue') === 'en' ? 'en' : 'fr', isset($_POST['notifications']) ? 1 : 0]);
            if ($client) q('UPDATE clients SET nom = ?, prenom = ?, telephone = ? WHERE id = ?', [post('nom'), post('prenom'), post('telephone'), $client['id']]);
            if ($nouveau !== '') {
                q('UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?', [password_hash($nouveau, PASSWORD_DEFAULT), $u['id']]);
                journal_audit('mot de passe changé', 'utilisateur', (int) $u['id']);
            }
            if ($email !== $u['email']) {
                q('UPDATE utilisateurs SET email_en_attente = ? WHERE id = ?', [$email, $u['id']]);
                journal_audit('demande de changement d’adresse', 'utilisateur', (int) $u['id']);
                envoyer_lien((int) $u['id'], $email, '/verifier-nouvelle-adresse');
                aller('/profil', 'Un lien de confirmation a été envoyé. Votre adresse actuelle reste active.');
            }
            aller('/profil', 'Profil enregistré.');
        }
    }
    vue('profil', 'Mon profil', compact('u', 'client', 'erreurs'));
});

Flight::route('POST /verifier-nouvelle-adresse/renvoyer', function () {
    $u = exiger();
    if (!$u['email_en_attente']) aller('/profil', 'Aucune nouvelle adresse à vérifier.', 'erreur');
    envoyer_lien((int) $u['id'], $u['email_en_attente'], '/verifier-nouvelle-adresse');
    journal_audit('renvoi de confirmation d’adresse', 'utilisateur', (int) $u['id']);
    aller('/profil', 'Lien de confirmation renvoyé.');
});

Flight::route('GET /utilisateurs', function () {
    exiger('administrateur');
    $utilisateurs = q('SELECT id, email, role FROM utilisateurs ORDER BY email')->fetchAll();
    $journal = q('SELECT * FROM journal ORDER BY id DESC LIMIT 20')->fetchAll();
    vue('utilisateurs', 'Utilisateurs', compact('utilisateurs', 'journal'));
});

Flight::route('POST /utilisateurs/@id:[0-9]+/role', function ($id) {
    $u = exiger('administrateur');
    if ((int) $id === (int) $u['id'] || !in_array(post('role'), ['utilisateur', 'gestionnaire', 'administrateur'], true)) {
        aller('/utilisateurs', 'Changement refusé.', 'erreur');
    }
    q('UPDATE utilisateurs SET role = ? WHERE id = ?', [post('role'), $id]);
    journal('rôle modifié : ' . post('role'), 'utilisateur', (int) $id);
    aller('/utilisateurs', 'Rôle modifié.');
});


Flight::route('GET /admin/journal', function () {
    exiger('administrateur');
    $conditions = ['1 = 1'];
    $params = [];
    $erreurs = [];
    $action = get('action');
    $utilisateur = get('utilisateur');
    $debut = get('debut');
    $fin = get('fin');
    if ($action !== '') { $conditions[] = 'a.action LIKE ?'; $params[] = '%' . $action . '%'; }
    if ($utilisateur !== '') {
        $id = filter_var($utilisateur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) { $erreurs[] = 'Identifiant utilisateur invalide.'; $utilisateur = ''; }
        else { $conditions[] = 'a.utilisateur_id = ?'; $params[] = $id; }
    }
    $dateValide = static function (string $date): bool {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date, $m)) return false;
        [$annee, $mois, $jour] = array_map('intval', explode('-', $date));
        return checkdate($mois, $jour, $annee);
    };
    if ($debut !== '' && !$dateValide($debut)) { $erreurs[] = 'Date de début invalide.'; $debut = ''; }
    if ($fin !== '' && !$dateValide($fin)) { $erreurs[] = 'Date de fin invalide.'; $fin = ''; }
    if ($debut !== '' && $fin !== '' && $debut > $fin) {
        $erreurs[] = 'La date de début doit précéder la date de fin.';
        $debut = $fin = '';
    }
    if ($debut !== '') { $conditions[] = 'date(a.cree_le) >= date(?)'; $params[] = $debut; }
    if ($fin !== '') { $conditions[] = 'date(a.cree_le) <= date(?)'; $params[] = $fin; }
    $from = 'FROM audit_logs a LEFT JOIN utilisateurs u ON u.id = a.utilisateur_id WHERE ' . implode(' AND ', $conditions);
    $r = paginer('SELECT a.id, a.cree_le, a.action, a.cible_type, a.cible_id, u.email AS utilisateur', $from,
        $params, ['date' => 'a.cree_le', 'action' => 'a.action', 'utilisateur' => 'u.email'], 'date');
    $utilisateurs = q('SELECT id, email FROM utilisateurs ORDER BY email')->fetchAll();
    vue('audit/journal', 'Journal des actions', compact('r', 'action', 'utilisateur', 'debut', 'fin', 'erreurs', 'utilisateurs'), ['Administration' => '/utilisateurs']);
});

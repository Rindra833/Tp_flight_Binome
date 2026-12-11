<?php
const PENALITE_PAR_JOUR = 500;
const DUREE_EMPRUNT = 14;
const PAR_PAGE = 5;
const SEUIL_STOCK_BAS = 2;

function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

function q(string $sql, array $p = []): PDOStatement
{
    $s = Flight::db()->prepare($sql);
    $s->execute($p);
    return $s;
}

function post(string $cle): string { return trim((string) ($_POST[$cle] ?? '')); }
function get(string $cle): string { $v = $_GET[$cle] ?? ''; return is_string($v) ? trim($v) : ''; }

function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function champ_csrf(): string { return '<input type="hidden" name="csrf" value="' . csrf() . '">'; }

function aller(string $url, ?string $message = null, string $type = 'succes'): void
{
    if ($message !== null) {
        $_SESSION['flash'] = [$type, $message];
    }
    header('Location: ' . $url);
    exit;
}

function moi(): ?array
{
    if (empty($_SESSION['id'])) {
        return null;
    }
    // Le rôle est relu en base à chaque requête : jamais envoyé par le client
    return q("SELECT u.*, c.id AS client_id, c.supprime_le AS client_supprime,
                     COALESCE(p.langue, 'fr') AS langue, COALESCE(p.notifications, 1) AS notifications
              FROM utilisateurs u LEFT JOIN clients c ON c.utilisateur_id = u.id
              LEFT JOIN preferences_utilisateur p ON p.utilisateur_id = u.id WHERE u.id = ?", [$_SESSION['id']])->fetch() ?: null;
}

function est_gestion(): bool { return in_array(moi()['role'] ?? '', ['gestionnaire', 'administrateur'], true); }

function exiger(string ...$roles): array
{
    $u = moi() ?? aller('/connexion', 'Connectez-vous pour continuer.', 'erreur');
    if ($roles && !in_array($u['role'], $roles, true)) {
        http_response_code(403);
        vue('403', 'Accès refusé');
        exit;
    }
    return $u;
}
function exiger_gestion(): array { return exiger('gestionnaire', 'administrateur'); }

function introuvable(): void { Flight::notFound(); exit; }

function journal_audit(string $action, ?string $type = null, ?int $id = null): void
{
    q('INSERT INTO audit_logs (utilisateur_id, action, cible_type, cible_id) VALUES (?, ?, ?, ?)',
        [$_SESSION['id'] ?? null, $action, $type, $id]);
}

function journal(string $action, ?string $type = null, ?int $id = null): void
{
    q('INSERT INTO journal (utilisateur_id, action) VALUES (?, ?)', [$_SESSION['id'] ?? null, $action]);
    journal_audit($action, $type, $id);
}

function vue(string $nom, string $titre, array $donnees = [], array $fil = []): void
{
    Flight::render($nom, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre, 'fil' => $fil]);
}

// Tri, recherche et pagination faits en SQL
function paginer(string $select, string $from, array $p, array $tris, string $defaut): array
{
    $tri = isset($tris[get('tri')]) ? get('tri') : $defaut;
    $sens = get('sens') === 'desc' ? 'DESC' : 'ASC';
    $total = (int) q("SELECT COUNT(*) $from", $p)->fetchColumn();
    $pages = max(1, (int) ceil($total / PAR_PAGE));
    $page = min($pages, max(1, (int) get('page')));
    $lignes = q("$select $from ORDER BY {$tris[$tri]} $sens LIMIT " . PAR_PAGE . ' OFFSET ' . (($page - 1) * PAR_PAGE), $p)->fetchAll();
    return compact('lignes', 'total', 'pages', 'page');
}

function lien(array $changements): string { return '?' . e(http_build_query(array_merge($_GET, $changements))); }

function entete_tri(string $cle, string $texte): string
{
    $sens = get('tri') === $cle && get('sens') !== 'desc' ? 'desc' : 'asc';
    return '<th><a href="' . lien(['tri' => $cle, 'sens' => $sens, 'page' => 1]) . '">' . e($texte) . '</a></th>';
}

function pagination(array $r): string
{
    $h = '<p class="pages">' . $r['total'] . ' résultat(s) — page ' . $r['page'] . '/' . $r['pages'];
    if ($r['page'] > 1) $h .= ' <a href="' . lien(['page' => $r['page'] - 1]) . '">Précédent</a>';
    if ($r['page'] < $r['pages']) $h .= ' <a href="' . lien(['page' => $r['page'] + 1]) . '">Suivant</a>';
    return $h . '</p>';
}

// Écrit le lien dans un fichier local à la place d'un envoi d'e-mail
function envoyer_lien(int $id, string $email, string $chemin): void
{
    $jeton = bin2hex(random_bytes(32));
    q("UPDATE utilisateurs SET jeton = ?, jeton_expire_le = datetime('now', '+1 hour') WHERE id = ?",
        [hash('sha256', $chemin . $jeton), $id]);
    file_put_contents(__DIR__ . '/../storage/emails.log',
        date('c') . " $email http://localhost:8000$chemin?jeton=$jeton\n", FILE_APPEND);
}

function par_jeton(string $chemin, string $jeton): ?array
{
    return q("SELECT * FROM utilisateurs WHERE jeton = ? AND jeton_expire_le > datetime('now')",
        [hash('sha256', $chemin . $jeton)])->fetch() ?: null;
}

function erreurs_mot_de_passe(string $mdp): array
{
    return strlen($mdp) < 8 ? ['Le mot de passe doit contenir au moins 8 caractères.'] : [];
}

// Crée la pénalité des emprunts en retard ou la met à jour tant qu'elle n'est pas payée
function calculer_penalites(): void
{
    q("INSERT INTO penalites (emprunt_id, montant)
       SELECT id, CAST(julianday(COALESCE(date_retour, date('now'))) - julianday(date_retour_prevue) AS INTEGER) * " . PENALITE_PAR_JOUR . "
       FROM emprunts WHERE COALESCE(date_retour, date('now')) > date_retour_prevue
       ON CONFLICT(emprunt_id) DO UPDATE SET montant = excluded.montant WHERE penalites.payee_le IS NULL");
}
